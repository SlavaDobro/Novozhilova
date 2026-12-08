<script lang="ts">
	import { contacts } from '#lib/site.js';

	const configs = ['УНФ', 'УТ', 'КА', 'ERP', 'Отраслевая', 'Не знаю'];
	const needs = [
		{ id: 'ДДС', phrase: 'ДДС' },
		{ id: 'ОПиУ', phrase: 'ОПиУ' },
		{ id: 'Баланс', phrase: 'управленческий баланс' },
		{ id: 'Справочники', phrase: 'порядок в справочниках' },
		{ id: 'ТЗ программисту', phrase: 'ТЗ для программиста' }
	];

	let config = $state('');
	let picked = $state<string[]>([]);
	let status = $state('');

	const message = $derived.by(() => {
		const parts = ['Здравствуйте, Марина!'];
		if (config === 'Не знаю') parts.push('Какая у нас конфигурация 1С, не знаю.');
		else if (config === 'Отраслевая') parts.push('У нас отраслевая конфигурация 1С.');
		else if (config) parts.push(`У нас 1С ${config}.`);
		const list = needs.filter((n) => picked.includes(n.id)).map((n) => n.phrase);
		parts.push(list.length ? `Интересует: ${list.join(', ')}.` : 'Хочу обсудить управленческий учёт.');
		return parts.join(' ');
	});

	const waHref = $derived(`${contacts.whatsapp}?text=${encodeURIComponent(message)}`);

	let preview = $state<HTMLParagraphElement>();

	// запасной путь для браузеров без Clipboard API: выделить текст и скопировать командой
	function copyBySelection(): boolean {
		const range = document.createRange();
		if (!preview) return false;
		range.selectNodeContents(preview);
		const sel = window.getSelection();
		sel?.removeAllRanges();
		sel?.addRange(range);
		try {
			return document.execCommand('copy');
		} catch {
			return false;
		}
	}

	async function copy() {
		let ok = false;
		try {
			await navigator.clipboard.writeText(message);
			ok = true;
		} catch {
			ok = copyBySelection();
		}
		status = ok
			? 'Текст скопирован. Вставьте его в Telegram или в письмо.'
			: 'Не получилось скопировать. Текст сообщения выделен, скопируйте его вручную.';
	}
</script>

<!-- купон: собрать первое сообщение кликами, без формы и без сервера -->
<div class="coupon">
	<h3 class="c-title serif">Соберите сообщение</h3>
	<p class="c-sub">Отметьте, что подходит, и&nbsp;отправьте готовый текст.</p>

	<fieldset>
		<legend>Какая у&nbsp;вас 1С</legend>
		<div class="chips">
			{#each configs as c (c)}
				<label class="chip radio">
					<input type="radio" name="config" value={c} bind:group={config} />
					<span class="mark" aria-hidden="true"></span>{c}
				</label>
			{/each}
		</div>
	</fieldset>

	<fieldset>
		<legend>Что нужно</legend>
		<div class="chips">
			{#each needs as n (n.id)}
				<label class="chip">
					<input type="checkbox" value={n.id} bind:group={picked} />
					<span class="mark" aria-hidden="true"></span>{n.id}
				</label>
			{/each}
		</div>
	</fieldset>

	<p class="p-label" id="coupon-text-label">Текст сообщения</p>
	<p class="preview" aria-labelledby="coupon-text-label" bind:this={preview}>{message}</p>

	<div class="c-actions">
		<a class="btn btn-red" href={waHref} target="_blank" rel="noopener"
			>Отправить в&nbsp;WhatsApp<span class="sr-only"> (в новой вкладке)</span></a
		>
		<button type="button" class="btn c-copy" onclick={copy}>Скопировать текст</button>
	</div>
	<p class="status" role="status">{status}</p>
</div>

<style>
	.coupon {
		position: relative;
		background: #fff;
		color: var(--color-ink);
		padding: clamp(1.25rem, 2.5vw, 1.75rem);
		/* линия отреза, как у купона в журнале */
		outline: 1.5px dashed rgb(255 255 255 / 0.85);
		outline-offset: 0.5rem;
	}

	.c-title {
		font-size: clamp(1.5rem, 1.2rem + 0.8vw, 1.875rem);
		font-weight: 400;
		line-height: 1.1;
	}

	.c-sub {
		margin-top: 0.4rem;
		font-size: 0.9375rem;
		color: var(--color-ink-2);
	}

	fieldset {
		border: 0;
		margin: 1.25rem 0 0;
		padding: 0;
		min-width: 0;
	}

	legend {
		padding: 0;
		margin-bottom: 0.5rem;
		font-size: 0.875rem;
		font-weight: 600;
	}

	.chips {
		display: flex;
		flex-wrap: wrap;
		gap: 0.4rem;
	}

	.chip {
		position: relative;
		display: inline-flex;
		align-items: center;
		gap: 0.45rem;
		min-height: 2.75rem;
		padding: 0.35rem 0.85rem 0.35rem 0.65rem;
		border: 1.5px solid var(--color-line);
		border-radius: 999px;
		font-size: 0.9375rem;
		cursor: pointer;
		transition:
			border-color 150ms ease-out,
			background-color 150ms ease-out;
	}

	.chip input {
		position: absolute;
		inset: 0;
		opacity: 0;
		margin: 0;
		cursor: pointer;
	}

	/* отметка видна и без цвета: пустой квадрат или круг, затем галочка или точка */
	.mark {
		flex: none;
		width: 1rem;
		height: 1rem;
		border: 1.5px solid var(--color-ink-2);
		border-radius: 0.2rem;
		background: no-repeat center / 0.7rem;
	}

	.radio .mark {
		border-radius: 50%;
	}

	@media (hover: hover) {
		.chip:hover {
			border-color: var(--color-ink-2);
		}
	}

	.chip:has(:checked) {
		border-color: var(--color-red);
		background: #fbe9ea;
	}

	.chip:has(:checked) .mark {
		border-color: var(--color-red);
		background-color: var(--color-red);
		background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath d='M2 6.4 4.8 9 10 3' fill='none' stroke='%23fff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
	}

	.radio:has(:checked) .mark {
		background-image: none;
		box-shadow: inset 0 0 0 0.2rem #fff;
	}

	.chip:has(:focus-visible) {
		outline: 2px solid var(--color-ink);
		outline-offset: 2px;
	}

	.p-label {
		margin-top: 1.25rem;
		font-size: 0.875rem;
		font-weight: 600;
	}

	.preview {
		margin-top: 0.4rem;
		padding: 0.85rem 1rem;
		background: var(--color-brick);
		font-size: 0.9375rem;
		line-height: 1.45;
		user-select: all;
	}

	.c-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 0.5rem;
		margin-top: 1rem;
	}

	.c-copy {
		cursor: pointer;
		background: transparent;
		color: var(--color-ink);
		border: 1.5px solid var(--color-ink);
	}

	@media (hover: hover) {
		.c-copy:hover {
			background: var(--color-brick);
		}
	}

	.status {
		margin-top: 0.6rem;
		min-height: 1.4em;
		font-size: 0.875rem;
		color: var(--color-ink-2);
	}

	@media (max-width: 479px) {
		.c-actions .btn {
			width: 100%;
		}
	}
</style>
