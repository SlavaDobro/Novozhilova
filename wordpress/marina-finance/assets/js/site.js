/* Скрипты сайта «Марина Finance»: шапка, меню, обложка, появление блоков, купон, куки. Библиотек нет. */
(() => {
	'use strict';

	const root = document.documentElement;
	const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ---------- Появление блоков ---------- */

	// Начальные состояния анимаций включает класс js. Если скрипт не загрузился, весь текст просто виден.
	const reveal = [...document.querySelectorAll('[data-inview]')];
	if (reduced() || !('IntersectionObserver' in window)) {
		for (const el of reveal) el.classList.add('on');
	} else {
		for (const el of reveal) {
			const box = el.getBoundingClientRect();
			// то, что уже на экране или выше, не прячем: иначе текст моргнёт
			if (box.top < window.innerHeight) {
				el.classList.add('on');
				continue;
			}
			const io = new IntersectionObserver(
				(entries) => {
					if (entries.some((e) => e.isIntersecting)) {
						el.classList.add('on');
						io.disconnect();
					}
				},
				{ threshold: Number(el.dataset.inview) }
			);
			io.observe(el);
		}
	}
	root.classList.add('js');

	/* ---------- Имя на обложке точно по ширине полосы ---------- */

	const mast = document.querySelector('.mast');
	if (mast) {
		const word = mast.querySelector('.word');
		const fit = () => {
			mast.style.fontSize = '100px';
			const width = word.getBoundingClientRect().width;
			mast.style.fontSize = width ? ((100 * mast.clientWidth) / width) * 0.995 + 'px' : '';
		};
		fit();
		document.fonts?.ready.then(fit);
		if ('ResizeObserver' in window) new ResizeObserver(fit).observe(mast);
		window.addEventListener('resize', fit);
	}

	/* ---------- Шапка: красная над обложкой, белая ниже ---------- */

	const bar = document.querySelector('.bar');
	const cover = document.getElementById('top');
	if (bar && cover) {
		const write = bar.querySelector('.write');
		const brandCover = bar.querySelector('.brand-cover');
		const brandSolid = bar.querySelector('.brand-solid');
		let raf = 0;
		const check = () => {
			raf = 0;
			const solid = window.scrollY > cover.offsetHeight - 72;
			bar.classList.toggle('solid', solid);
			write?.classList.toggle('btn-red', solid);
			write?.classList.toggle('btn-white', !solid);
			brandCover.setAttribute('aria-hidden', String(solid));
			brandSolid.setAttribute('aria-hidden', String(!solid));
		};
		const onScroll = () => {
			if (!raf) raf = requestAnimationFrame(check);
		};
		check();
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll);
	}

	/* ---------- Меню на телефоне ---------- */

	const menu = document.getElementById('menu');
	const toggle = bar?.querySelector('.menu-btn');
	if (menu && toggle) {
		const label = toggle.querySelector('.menu-label');
		let open = false;
		let motion;

		const setOpen = (value) => {
			if (open === value) return;
			open = value;
			motion?.cancel();
			bar.classList.toggle('open', open);
			toggle.setAttribute('aria-expanded', String(open));
			label.textContent = open ? toggle.dataset.close : toggle.dataset.open;
			root.style.overflow = open ? 'hidden' : '';
			for (const el of document.querySelectorAll('main, footer, .skip, .cookies')) el.inert = open;

			if (open) {
				menu.hidden = false;
				// шторка опускается сверху
				motion = menu.animate([{ clipPath: 'inset(0 0 100% 0)' }, { clipPath: 'inset(0)' }], {
					duration: reduced() ? 0 : 320,
					easing: 'cubic-bezier(0.215, 0.61, 0.355, 1)'
				});
				menu.querySelector('a')?.focus();
			} else {
				motion = menu.animate([{ opacity: 1 }, { opacity: 0 }], { duration: reduced() ? 0 : 150, fill: 'forwards' });
				motion.onfinish = () => {
					menu.hidden = true;
					motion.cancel();
				};
				toggle.focus();
			}
		};

		toggle.addEventListener('click', () => setOpen(!open));
		menu.addEventListener('click', (e) => {
			if (e.target.closest('nav > a')) setOpen(false);
		});
		window.addEventListener('keydown', (e) => {
			if (!open) return;
			if (e.key === 'Escape') setOpen(false);
			if (e.key !== 'Tab') return;
			const items = [toggle, ...menu.querySelectorAll('a')];
			const i = items.indexOf(document.activeElement);
			if (e.shiftKey && i <= 0) {
				e.preventDefault();
				items[items.length - 1].focus();
			} else if (!e.shiftKey && i === items.length - 1) {
				e.preventDefault();
				items[0].focus();
			}
		});
		// меню закрывается, когда ширина дорастает до полной навигации
		window.matchMedia('(min-width: 1180px)').addEventListener('change', (e) => e.matches && setOpen(false));
	}

	/* ---------- Купон: сообщение собирается из отмеченного ---------- */

	const coupon = document.querySelector('.coupon');
	if (coupon) {
		const preview = coupon.querySelector('.preview');
		const status = coupon.querySelector('.status');
		const send = coupon.querySelector('[data-wa]');
		let message = preview.textContent;

		coupon.addEventListener('change', () => {
			const config = coupon.querySelector('input[type=radio]:checked');
			const needs = [...coupon.querySelectorAll('input[type=checkbox]:checked')].map((n) => n.dataset.phrase);
			message = [
				coupon.dataset.greeting,
				config?.dataset.phrase,
				needs.length ? `${coupon.dataset.intro} ${needs.join(', ')}.`.trim() : coupon.dataset.empty
			]
				.filter(Boolean)
				.join(' ');
			preview.textContent = message;
			status.textContent = '';
			// только настоящий адрес WhatsApp: в записи автор мог бы подставить похожий блок со своей ссылкой
			if (send && /^https:\/\/wa\.me\/\d+$/.test(send.dataset.wa)) {
				send.href = `${send.dataset.wa}?text=${encodeURIComponent(message)}`;
			}
		});

		// запасной путь для браузеров без Clipboard API: выделить текст и скопировать командой
		const copyBySelection = () => {
			const range = document.createRange();
			range.selectNodeContents(preview);
			const selection = window.getSelection();
			selection.removeAllRanges();
			selection.addRange(range);
			try {
				return document.execCommand('copy');
			} catch {
				return false;
			}
		};

		coupon.querySelector('.c-copy')?.addEventListener('click', async () => {
			let ok = true;
			try {
				await navigator.clipboard.writeText(message);
			} catch {
				ok = copyBySelection();
			}
			status.textContent = ok ? coupon.dataset.ok : coupon.dataset.fail;
		});
	}

	/* ---------- Куки: счётчики включаются только после согласия ---------- */

	const cookies = document.getElementById('cookies');
	if (cookies) {
		const KEY = 'marina-cookies';
		const YEAR = 365 * 24 * 60 * 60 * 1000;
		const set = cookies.dataset.set;
		const state = cookies.querySelector('.ck-state');
		const count = cookies.querySelector('.ck-count');
		const stamp = cookies.querySelector('.ck-stamp');
		const status = cookies.querySelector('[role=status]');
		let opener = null;
		let busy = false;
		let closing = false;
		let motion;

		// Выбор действует год и только для этого набора сервисов: появился новый — спрашиваем снова.
		const read = () => {
			try {
				const saved = JSON.parse(localStorage.getItem(KEY));
				return saved?.set === set && Date.now() - saved.at < YEAR ? saved : null;
			} catch {
				return null;
			}
		};
		let choice = read();

		const tally = () => {
			count.textContent = document.cookie.split(';').filter((c) => c.trim()).length;
		};

		// Код сервиса вставляется так, как если бы он стоял в странице: скрипты по порядку, остальное как есть.
		const run = async (code) => {
			const box = document.createElement('template');
			box.innerHTML = code;
			for (const el of box.content.querySelectorAll('noscript')) el.remove();
			const scripts = [...box.content.querySelectorAll('script')];
			const slots = scripts.map((old) => {
				const slot = document.createComment('');
				old.replaceWith(slot);
				return slot;
			});
			document.body.append(box.content);
			for (const [i, old] of scripts.entries()) {
				const script = document.createElement('script');
				for (const { name, value } of old.attributes) script.setAttribute(name, value);
				script.textContent = old.textContent;
				const wait = old.src && !old.async && !old.defer;
				const loaded = wait && new Promise((done) => (script.onload = script.onerror = done));
				slots[i].replaceWith(script);
				if (wait) await loaded;
			}
		};

		let started = false;
		const start = () => {
			if (started) return;
			started = true;
			// сервисы независимы: сломанный код одного не мешает остальным
			for (const code of JSON.parse(cookies.dataset.codes)) run(code);
		};

		// Куки счётчиков стоят на домене верхнего уровня, поэтому стираем и на нём, и на поддоменах.
		// Куки WordPress не трогаем: они есть только у тех, кто вошёл в админку.
		const erase = () => {
			const own = /^(wp-|wordpress|comment_author|PHPSESSID)/i;
			const parts = location.hostname.split('.');
			const domains = ['', ...parts.map((_, i) => '; domain=.' + parts.slice(i).join('.'))];
			for (const item of document.cookie.split(';')) {
				const name = item.split('=')[0].trim();
				if (!name || own.test(name)) continue;
				for (const domain of domains) document.cookie = `${name}=; path=/; max-age=0${domain}`;
			}
			try {
				for (const key of Object.keys(localStorage)) if (key !== KEY && !own.test(key)) localStorage.removeItem(key);
			} catch {
				/* память браузера закрыта, стирать нечего */
			}
		};

		const render = () => {
			if (choice) state.textContent = choice.ok ? cookies.dataset.on : cookies.dataset.off;
			state.classList.toggle('is-on', Boolean(choice?.ok));
			tally();
		};

		const space = () => root.style.setProperty('--cookies', cookies.hidden ? '0px' : cookies.offsetHeight + 'px');
		if ('ResizeObserver' in window) new ResizeObserver(space).observe(cookies);

		const show = () => {
			if (!cookies.hidden && !closing) return;
			// лист ещё уезжает, а его снова открыли: возвращаем
			closing = false;
			motion?.cancel();
			stamp?.classList.remove('on');
			status.textContent = '';
			render();
			cookies.hidden = false;
			space();
			motion = cookies.animate(
				reduced() ? [{ opacity: 0 }, { opacity: 1 }] : [{ transform: 'translateY(100%)' }, { transform: 'none' }],
				{ duration: reduced() ? 150 : 450, easing: 'cubic-bezier(0.2, 0, 0, 1)' }
			);
		};

		const hide = (done) => {
			const focused = cookies.contains(document.activeElement);
			closing = true;
			motion?.cancel();
			motion = cookies.animate(
				reduced() ? [{ opacity: 1 }, { opacity: 0 }] : [{ transform: 'none' }, { transform: 'translateY(100%)' }],
				{ duration: reduced() ? 150 : 260, easing: 'ease-in', fill: 'forwards' }
			);
			motion.onfinish = () => {
				closing = false;
				cookies.hidden = true;
				motion.cancel();
				space();
				if (focused) opener?.focus({ preventScroll: true });
				opener = null;
				busy = false;
				done?.();
			};
		};

		const decide = (ok) => {
			if (busy) return;
			busy = true;
			const was = Boolean(choice?.ok);
			choice = { set, ok, at: Date.now() };
			try {
				localStorage.setItem(KEY, JSON.stringify(choice));
			} catch {
				/* память браузера закрыта: выбор действует до ухода со страницы */
			}
			if (ok) start();
			else if (was) erase();
			render();
			status.textContent = `${cookies.querySelector('.ck-state').previousElementSibling.textContent}: ${state.textContent}.`;
			stamp?.classList.add('on');
			// число растёт на глазах: счётчики ставят куки не сразу
			const ticking = setInterval(tally, 150);
			setTimeout(() => {
				clearInterval(ticking);
				// уже запущенные счётчики остановятся только с перезагрузкой страницы
				hide(was && !ok ? () => (erase(), location.reload()) : undefined);
			}, 1700);
		};

		document.addEventListener('click', (e) => {
			const button = e.target.closest('[data-cookies], a[href="#cookies"]');
			if (!button) return;
			if (button.dataset.cookies && button.dataset.cookies !== 'open') {
				if (cookies.contains(button)) decide(button.dataset.cookies === 'yes');
				return;
			}
			e.preventDefault();
			if (busy) return;
			opener = button;
			show();
			cookies.focus({ preventScroll: true });
		});
		window.addEventListener('keydown', (e) => {
			// без решения закрывать нечем: иначе лист появится снова на следующей странице
			if (e.key === 'Escape' && choice && !busy && !cookies.hidden && cookies.contains(document.activeElement)) hide();
		});

		if (choice?.ok) start();
		// на главной сначала отыгрывает обложка
		if (!choice) setTimeout(show, cover && !reduced() ? 2000 : 600);
	}
})();
