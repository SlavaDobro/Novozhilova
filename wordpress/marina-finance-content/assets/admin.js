(() => {
	'use strict';

	const form = document.querySelector('.marina-form');
	if (!form) return;

	/* ---------- Разделы: виден один, адрес запоминается в строке браузера ---------- */

	const links = [...form.querySelectorAll('.marina-nav a')];
	const panels = [...form.querySelectorAll('.marina-panel')];
	const tabInputs = document.querySelectorAll('[data-marina-tab]');

	function show(id, focus) {
		const panel = panels.find((p) => p.id === id) || panels[0];
		for (const p of panels) p.hidden = p !== panel;
		for (const link of links) {
			if (link.hash === '#' + panel.id) link.setAttribute('aria-current', 'true');
			else link.removeAttribute('aria-current');
		}
		for (const input of tabInputs) input.value = panel.id.replace('marina-', '');
		if (focus) {
			window.scrollTo(0, 0);
			panel.querySelector('h2').focus({ preventScroll: true });
		}
	}

	form.querySelector('.marina-nav').addEventListener('click', (e) => {
		const link = e.target.closest('a');
		if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;
		e.preventDefault();
		history.replaceState(null, '', link.hash);
		show(link.hash.slice(1), true);
	});
	window.addEventListener('hashchange', () => show(location.hash.slice(1), true));
	show(location.hash.slice(1), false);
	// браузер мог прокрутить страницу к якорю раньше, чем скрылись остальные разделы
	if (location.hash) window.scrollTo(0, 0);

	// обновление страницы не должно повторять сообщение о сохранении
	const url = new URL(location.href);
	if (url.searchParams.has('marina_status')) {
		url.searchParams.delete('marina_status');
		history.replaceState(null, '', url);
	}

	// Браузер не сохранит форму с ошибкой в поле и промолчит, если раздел с этим полем скрыт.
	// Поэтому сначала открываем раздел, тогда подсказка появится у самого поля.
	form.querySelector('.marina-save button').addEventListener('click', () => {
		const wrong = form.querySelector('.marina-panel :invalid:not(fieldset)');
		if (wrong) show(wrong.closest('.marina-panel').id, false);
	});

	/* ---------- Коды сервисов: сломанный скрипт не сохраняем ---------- */

	// Мессенджеры портят код при пересылке: Telegram, например, съедает «||» как разметку спойлера.
	// Такой скрипт на сайте молча не выполнится, поэтому проверяем его здесь, до сохранения.
	const scriptTypes = ['', 'text/javascript', 'application/javascript', 'module'];

	function codeError(code) {
		const box = document.createElement('template');
		box.innerHTML = code;
		for (const script of box.content.querySelectorAll('script:not([src])')) {
			const type = (script.getAttribute('type') || '').trim().toLowerCase();
			if (!scriptTypes.includes(type) || type === 'module') continue;
			try {
				new Function(script.textContent);
			} catch (error) {
				return error.message;
			}
		}
		return '';
	}

	function checkCode(field) {
		const message = codeError(field.value);
		const id = field.id + '-error';
		let note = document.getElementById(id);
		if (!message) {
			note?.remove();
			field.removeAttribute('aria-invalid');
			field.setAttribute('aria-describedby', (field.getAttribute('aria-describedby') || '').replace(id, '').trim());
			if (!field.getAttribute('aria-describedby')) field.removeAttribute('aria-describedby');
			return true;
		}
		if (!note) {
			note = document.createElement('p');
			note.id = id;
			note.className = 'marina-code-error';
			field.after(note);
			field.setAttribute('aria-describedby', ((field.getAttribute('aria-describedby') || '') + ' ' + id).trim());
		}
		note.textContent = `В коде ошибка, на сайте он не заработает (${message}). Скопируйте код заново из кабинета сервиса или из файла, не из сообщения в мессенджере.`;
		field.setAttribute('aria-invalid', 'true');
		return false;
	}

	form.addEventListener('change', (e) => {
		if (e.target.matches('[data-marina-code]')) checkCode(e.target);
	});
	form.addEventListener(
		'submit',
		(e) => {
			const broken = [...form.querySelectorAll('[data-marina-code]')].filter((field) => !checkCode(field));
			if (!broken.length) return;
			e.preventDefault();
			e.stopImmediatePropagation();
			show(broken[0].closest('.marina-panel').id, false);
			broken[0].focus();
		},
		true
	);

	/* ---------- Несохранённые изменения ---------- */

	const note = form.querySelector('.marina-dirty');
	let dirty = false;

	function setDirty() {
		if (dirty) return;
		dirty = true;
		note.textContent = 'Есть несохранённые изменения';
	}

	form.addEventListener('input', setDirty);
	form.addEventListener('submit', () => {
		dirty = false;
	});
	window.addEventListener('beforeunload', (e) => {
		if (dirty) e.preventDefault();
	});

	/* ---------- Группы: добавить, удалить, переставить ---------- */

	function refresh(box) {
		const rows = [...box.querySelector('.marina-list').children];
		const max = Number(box.dataset.max);
		rows.forEach((row, i) => {
			const legend = row.querySelector('legend');
			legend.textContent = `${legend.dataset.title} ${i + 1}`;
			// в списке кнопок программы для незрячих должно быть понятно, чью строку двигаем
			for (const button of row.querySelectorAll('.marina-row-actions button')) {
				button.setAttribute('aria-label', `${button.textContent}: ${legend.textContent}`);
			}
			row.querySelector('[data-up]').disabled = i === 0;
			row.querySelector('[data-down]').disabled = i === rows.length - 1;
		});
		const full = rows.length >= max;
		box.querySelector('[data-add]').disabled = full;
		const limit = box.querySelector('.marina-full');
		limit.textContent = full ? limit.dataset.limit : '';
		const empty = box.querySelector('.marina-empty');
		if (empty) empty.hidden = rows.length > 0;
	}

	for (const box of form.querySelectorAll('.marina-rows')) {
		const template = box.querySelector('template');
		if (!template) continue;
		const list = box.querySelector('.marina-list');
		const add = box.querySelector('[data-add]');

		box.addEventListener('click', (e) => {
			const button = e.target.closest('button');
			if (!button) return;

			if (button === add) {
				const holder = document.createElement('div');
				holder.innerHTML = template.innerHTML.replaceAll('__i__', box.dataset.next++);
				const row = holder.firstElementChild;
				list.append(row);
				refresh(box);
				row.querySelector('input, textarea').focus();
				setDirty();
				return;
			}

			const row = button.closest('.marina-row');
			if (!row) return;

			if (button.hasAttribute('data-remove')) {
				const next = row.nextElementSibling || row.previousElementSibling;
				row.remove();
				refresh(box);
				(next ? next.querySelector('[data-remove]') : add).focus();
				setDirty();
			} else if (button.hasAttribute('data-up') || button.hasAttribute('data-down')) {
				if (button.hasAttribute('data-up')) row.previousElementSibling.before(row);
				else row.nextElementSibling.after(row);
				refresh(box);
				// на краю списка кнопка гаснет, и фокус переходит на соседнюю
				(button.disabled ? row.querySelector('.marina-row-actions button:not(:disabled)') : button).focus();
				setDirty();
			}
		});
		refresh(box);
	}

	/* ---------- Фото из медиатеки ---------- */

	for (const box of form.querySelectorAll('.marina-image')) {
		const img = box.querySelector('img');
		const input = box.querySelector('input');
		const reset = box.querySelector('[data-reset]');
		const pick = box.querySelector('[data-pick]');
		let frame;

		pick.addEventListener('click', () => {
			if (!frame) {
				frame = wp.media({
					title: 'Выберите фото',
					button: { text: 'Поставить на сайт' },
					library: { type: 'image' },
					multiple: false
				});
				frame.on('select', () => {
					const file = frame.state().get('selection').first().toJSON();
					input.value = file.id;
					img.src = file.sizes?.medium?.url || file.url;
					img.hidden = false;
					reset.hidden = false;
					setDirty();
				});
			}
			frame.open();
		});

		reset.addEventListener('click', () => {
			input.value = 0;
			img.src = box.dataset.default;
			img.hidden = !box.dataset.default;
			reset.hidden = true;
			pick.focus();
			setDirty();
		});
	}
})();
