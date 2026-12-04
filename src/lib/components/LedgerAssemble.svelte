<script lang="ts">
	import { flip } from 'svelte/animate';
	import { fade, fly } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { onMount } from 'svelte';
	import { money } from '#lib/site.js';

	type Art = 'buyers' | 'goods' | 'pay' | 'rent' | 'tax' | 'ads';

	const arts: Record<Art, string> = {
		buyers: 'Оплата от покупателей',
		goods: 'Закупка товаров',
		pay: 'Оплата труда',
		rent: 'Аренда',
		tax: 'Налоги и взносы',
		ads: 'Реклама'
	};

	const ops: { id: string; date: string; text: string; amount: number; art: Art }[] = [
		{ id: 'o1', date: '03.03', text: 'ООО «Вектор», оплата по счёту 118', amount: 412000, art: 'buyers' },
		{ id: 'o2', date: '04.03', text: 'ТД «Север», поставка', amount: -186400, art: 'goods' },
		{ id: 'o3', date: '05.03', text: 'Зарплата за февраль', amount: -148200, art: 'pay' },
		{ id: 'o4', date: '07.03', text: 'Аренда склада, март', amount: -62000, art: 'rent' },
		{ id: 'o5', date: '10.03', text: 'ИП Карпова, оплата по счёту 121', amount: 96500, art: 'buyers' },
		{ id: 'o6', date: '12.03', text: 'НДФЛ и страховые взносы', amount: -57300, art: 'tax' },
		{ id: 'o7', date: '14.03', text: 'ООО «Пак-Сервис», упаковка', amount: -38900, art: 'goods' },
		{ id: 'o8', date: '18.03', text: 'Реклама в интернете', amount: -24000, art: 'ads' }
	];

	type Row =
		| { key: string; kind: 'op'; op: (typeof ops)[number]; i: number }
		| { key: string; kind: 'total' | 'group' | 'item'; label: string; value: number; i: number };

	const start = 240000;
	const sum = (a: Art) => ops.filter((o) => o.art === a).reduce((s, o) => s + o.amount, 0);
	const first = (a: Art) => ops.find((o) => o.art === a)!.id;
	const inflow = ops.filter((o) => o.amount > 0).reduce((s, o) => s + o.amount, 0);
	const outflow = ops.filter((o) => o.amount < 0).reduce((s, o) => s + o.amount, 0);

	const outArts: Art[] = ['goods', 'pay', 'rent', 'tax', 'ads'];

	const reportRows: Row[] = [
		{ key: 'start', kind: 'total', label: 'Остаток на начало', value: start, i: 0 },
		{ key: 'g-in', kind: 'group', label: 'Поступления', value: inflow, i: 1 },
		{ key: first('buyers'), kind: 'item', label: arts.buyers, value: sum('buyers'), i: 2 },
		{ key: 'g-out', kind: 'group', label: 'Выплаты', value: outflow, i: 3 },
		...outArts.map(
			(a, n) => ({ key: first(a), kind: 'item', label: arts[a], value: sum(a), i: 4 + n }) as Row
		),
		{ key: 'end', kind: 'total', label: 'Остаток на конец', value: start + inflow + outflow, i: 9 }
	];

	const opRows: Row[] = ops.map((op, i) => ({ key: op.id, kind: 'op', op, i }));

	// 0 — сырая выписка, 1 — статьи разнесены, 2 — отчёт собран
	let phase = $state<0 | 1 | 2>(0);
	let reduced = $state(false);
	let timers: ReturnType<typeof setTimeout>[] = [];

	const rows = $derived(phase === 2 ? reportRows : opRows);

	function clear() {
		timers.forEach(clearTimeout);
		timers = [];
	}

	function assemble(delay = 0) {
		clear();
		if (reduced) {
			phase = 2;
			return;
		}
		timers.push(setTimeout(() => (phase = 1), delay));
		timers.push(setTimeout(() => (phase = 2), delay + 8 * 90 + 900));
	}

	function reset() {
		clear();
		phase = 0;
	}

	onMount(() => {
		reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (reduced) {
			phase = 2;
			return clear;
		}
		// собираем отчёт, когда карточку действительно видно (на мобиле она ниже первого экрана)
		const io = new IntersectionObserver(
			(entries) => {
				if (entries.some((e) => e.isIntersecting)) {
					io.disconnect();
					assemble(700);
				}
			},
			{ threshold: 0.55 }
		);
		io.observe(card);
		return () => {
			io.disconnect();
			clear();
		};
	});

	let card: HTMLDivElement;

	const status = $derived(
		phase === 0 ? 'Статьи не указаны' : phase === 1 ? 'Разношу по статьям' : 'Отчёт собран'
	);
</script>

<div
	bind:this={card}
	class="relative overflow-hidden rounded-[4px] bg-sheet text-ink shadow-[0_2px_0_rgba(13,20,36,0.04),0_40px_80px_-30px_rgba(5,9,20,0.55),0_14px_30px_-18px_rgba(5,9,20,0.35)]"
>
	<!-- шапка карточки -->
	<div class="flex items-start justify-between gap-4 border-b border-line-2 px-4 pt-5 pb-4 sm:px-6">
		<div class="min-w-0">
			<p class="serif text-[1.45rem] leading-[1.05] font-semibold">
				{phase === 2 ? 'Движение денег' : 'Выписка по расчётному счёту'}
			</p>
			<p class="mt-1 text-[0.82rem] text-ink-3">
				март, {phase === 2 ? 'по статьям' : '8 операций'}
			</p>
		</div>
		<p
			class="mt-0.5 flex shrink-0 items-center gap-2 rounded-full bg-porcelain px-2.5 py-1 text-[0.78rem] text-ink-2"
			aria-live="polite"
		>
			<span
				class="size-1.5 rounded-full transition-colors duration-300"
				class:bg-signal={phase === 0}
				class:bg-champagne={phase === 1}
				class:bg-ink={phase === 2}
			></span>
			{status}
		</p>
	</div>

	<!-- строки -->
	<ul class="relative h-[452px] px-2 py-1.5 sm:px-3" aria-label={phase === 2 ? 'Отчёт о движении денег за март' : 'Операции по счёту за март'}>
		{#each rows as row (row.key)}
			<li
				class="row"
				class:is-group={row.kind === 'group'}
				class:is-total={row.kind === 'total'}
				class:is-op={row.kind === 'op'}
				animate:flip={{ duration: reduced ? 0 : 650, easing: cubicOut }}
				in:fly={{ y: 8, duration: reduced ? 0 : 320, delay: reduced ? 0 : 250 + row.i * 40, easing: cubicOut }}
				out:fade={{ duration: reduced ? 0 : 160 }}
			>
				{#if row.kind === 'op'}
					<div class="min-w-0 flex-1">
						<p class="truncate text-[0.9rem] leading-snug">{row.op.text}</p>
						<p class="flex items-center gap-2 text-[0.78rem] leading-snug">
							<span class="num text-ink-3">{row.op.date}</span>
							<span class="chip-slot">
								<span class="chip-empty" class:hide={phase >= 1}>статья не указана</span>
								<span
									class="chip"
									class:show={phase >= 1}
									style:transition-delay={phase >= 1 ? `${row.i * 90}ms` : '0ms'}
								>
									{arts[row.op.art]}
								</span>
							</span>
						</p>
					</div>
					<span class="num shrink-0 text-[0.92rem]" class:text-signal={row.op.amount < 0}>
						{money(row.op.amount, true)}
					</span>
				{:else}
					<span
						class="min-w-0 flex-1 truncate"
						class:pl-5={row.kind === 'item'}
						class:font-semibold={row.kind !== 'item'}
					>
						{#if row.kind === 'group'}<span class="tree" aria-hidden="true">−</span>{/if}{row.label}
					</span>
					<span
						class="num shrink-0"
						class:font-semibold={row.kind !== 'item'}
						class:text-signal={row.value < 0}
					>
						{money(row.value)}
					</span>
				{/if}
			</li>
		{/each}
	</ul>

	<div class="flex items-center justify-between gap-3 border-t border-line-2 px-4 py-3 sm:px-6">
		<p class="text-[0.8rem] text-ink-3">Пример с условными цифрами</p>
		{#if phase === 2}
			<button type="button" class="ctl" onclick={reset}>Вернуть выписку</button>
		{:else}
			<button type="button" class="ctl" onclick={() => assemble(0)} disabled={phase === 1}>
				Собрать отчёт
			</button>
		{/if}
	</div>
</div>

<style>
	.row {
		display: flex;
		align-items: center;
		gap: 0.75rem;
		height: 44px;
		padding: 0 0.6rem;
		border-radius: 2px;
		font-size: 0.92rem;
	}

	.row.is-op {
		height: 50px;
	}

	.row.is-group {
		background: var(--color-group);
	}

	.row.is-total {
		background: var(--color-paper);
	}

	.tree {
		display: inline-grid;
		place-items: center;
		width: 0.95rem;
		height: 0.95rem;
		margin-right: 0.45rem;
		border: 1px solid #cdbf9f;
		border-radius: 3px;
		font-size: 0.7rem;
		line-height: 1;
		color: var(--color-ink-2);
		vertical-align: 0.08em;
	}

	.chip-slot {
		position: relative;
		display: inline-grid;
		min-width: 0;
	}

	.chip-empty,
	.chip {
		grid-area: 1 / 1;
		white-space: nowrap;
		transition-property: opacity, translate, filter;
		transition-duration: 260ms;
		transition-timing-function: cubic-bezier(0.2, 0, 0, 1);
	}

	.chip-empty {
		color: var(--color-signal);
	}

	.chip-empty.hide {
		opacity: 0;
		transition-duration: 150ms;
	}

	.chip {
		padding: 0 0.45rem;
		border-radius: 4px;
		background: var(--color-group);
		color: var(--color-ink);
		opacity: 0;
		translate: 0 4px;
		filter: blur(4px);
	}

	.chip.show {
		opacity: 1;
		translate: 0 0;
		filter: blur(0);
	}

	.ctl {
		min-height: 2.25rem;
		padding: 0 0.9rem;
		border-radius: 3px;
		border: 1px solid var(--color-line);
		font-size: 0.85rem;
		font-weight: 500;
		white-space: nowrap;
		transition-property: border-color, scale, opacity;
		transition-duration: 150ms;
		transition-timing-function: ease-out;
	}

	.ctl:disabled {
		opacity: 0.5;
	}

	.ctl:not(:disabled):active {
		scale: 0.96;
	}

	@media (hover: hover) {
		.ctl:not(:disabled):hover {
			border-color: var(--color-ink);
		}
	}
</style>
