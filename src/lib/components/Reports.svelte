<script lang="ts">
	import { reports } from '#lib/reports.js';
	import { money } from '#lib/site.js';
	import { slide, fade } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { ms } from '#lib/motion.js';

	let active = $state(0);
	let detailed = $state(true);
	let tabEls: HTMLButtonElement[] = $state([]);

	const r = $derived(reports[active]);
	const lines = $derived(r.lines.filter((l) => detailed || !l.detail));

	function onTabKey(e: KeyboardEvent) {
		const n = reports.length;
		let next = active;
		if (e.key === 'ArrowRight') next = (active + 1) % n;
		else if (e.key === 'ArrowLeft') next = (active - 1 + n) % n;
		else if (e.key === 'Home') next = 0;
		else if (e.key === 'End') next = n - 1;
		else return;
		e.preventDefault();
		active = next;
		tabEls[next]?.focus();
	}
</script>

<section id="reports" class="bg-sheet py-20 lg:py-32">
	<div class="wrap">
		<div class="grid gap-6 lg:grid-cols-12 lg:items-end">
			<h2 class="h2 lg:col-span-7">Три отчёта, которые отвечают на&nbsp;главные вопросы собственника</h2>
			<p class="lead lg:col-span-5 lg:pb-1">
				Каждый отчёт настраиваю под ваш бизнес и&nbsp;делаю в&nbsp;нескольких версиях: короткую
				для собственника и&nbsp;подробную для&nbsp;финансиста.
			</p>
		</div>

		<!-- вкладки -->
		<div
			class="tabs mt-12 lg:mt-16"
			role="tablist"
			aria-label="Отчёты"
			tabindex="-1"
			onkeydown={onTabKey}
		>
			{#each reports as rep, i}
				<button
					bind:this={tabEls[i]}
					type="button"
					role="tab"
					id="tab-{rep.id}"
					aria-controls="panel-{rep.id}"
					aria-selected={active === i}
					tabindex={active === i ? 0 : -1}
					class="tab"
					class:on={active === i}
					onclick={() => (active = i)}
				>
					<span class="tab-name">{rep.tab}</span>
					<span class="tab-q">{rep.question}</span>
				</button>
			{/each}
			<span class="indicator" style:--i={active} aria-hidden="true"></span>
		</div>

		{#key r.id}
			<div
				class="mt-10 grid gap-10 lg:mt-14 lg:grid-cols-12 lg:gap-12"
				role="tabpanel"
				id="panel-{r.id}"
				aria-labelledby="tab-{r.id}"
				in:fade={{ duration: ms(180) }}
			>
				<div class="lg:col-span-5">
					<h3 class="text-[1.6rem] leading-tight font-semibold tracking-[-0.02em] lg:text-[2rem]">
						{r.title}
					</h3>
					<p class="mt-4 max-w-[30rem] text-ink-2">{r.text}</p>

					<p class="mt-8 font-medium">Что настраиваю</p>
					<ul class="mt-3 space-y-2.5">
						{#each r.setup as s}
							<li class="flex gap-3 text-ink-2">
								<span class="mt-[0.6em] h-[2px] w-3 shrink-0 rounded bg-signal" aria-hidden="true"></span>
								{s}
							</li>
						{/each}
					</ul>
				</div>

				<div class="lg:col-span-7">
					<div class="overflow-hidden rounded-[14px] bg-paper ring-1 ring-line">
						<div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3 sm:px-5">
							<p class="text-sm text-ink-2">
								<span class="font-medium text-ink">{r.title}</span>, {r.period}
							</p>
							<div class="seg" role="group" aria-label="Версия отчёта">
								<button type="button" aria-pressed={!detailed} class:on={!detailed} onclick={() => (detailed = false)}>
									Для собственника
								</button>
								<button type="button" aria-pressed={detailed} class:on={detailed} onclick={() => (detailed = true)}>
									Подробно
								</button>
							</div>
						</div>

						<table class="w-full text-[0.92rem] sm:text-[0.95rem]">
							<caption class="sr-only">{r.title}, {r.period}, пример</caption>
							<thead class="sr-only">
								<tr><th scope="col">Статья</th><th scope="col">Сумма, ₽</th></tr>
							</thead>
							<tbody>
								{#each lines as l (l.label + l.kind)}
									<tr class="ln {l.kind}" class:sub={l.detail}>
										<th scope="row" class="text-left font-[inherit]">
											<div class="cell" transition:slide={{ duration: ms(220), easing: cubicOut }}>
												{#if l.kind === 'group'}<span class="tree" aria-hidden="true">{detailed ? '−' : '+'}</span>{/if}
												{l.label}
											</div>
										</th>
										<td class="text-right">
											<div class="cell num justify-end" class:text-signal={typeof l.value === 'number' && l.value < 0} transition:slide={{ duration: ms(220), easing: cubicOut }}>
												{typeof l.value === 'number' ? money(l.value) : l.value}
											</div>
										</td>
									</tr>
								{/each}
							</tbody>
						</table>
						<p class="border-t border-line px-4 py-3 text-[0.8rem] text-ink-3 sm:px-5">
							Пример с условными цифрами. Суммы в рублях.
						</p>
					</div>
				</div>
			</div>
		{/key}
	</div>
</section>

<style>
	.tabs {
		position: relative;
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		border-bottom: 1px solid var(--color-line);
	}

	.tab {
		display: flex;
		flex-direction: column;
		align-items: flex-start;
		gap: 0.3rem;
		padding: 0 0.75rem 1.1rem 0;
		text-align: left;
		color: var(--color-ink-3);
		transition: color 150ms ease-out;
	}

	.tab.on {
		color: var(--color-ink);
	}

	@media (hover: hover) {
		.tab:not(.on):hover {
			color: var(--color-ink-2);
		}
	}

	.tab-name {
		font-size: clamp(1.6rem, 1rem + 2.6vw, 3rem);
		font-weight: 600;
		letter-spacing: -0.03em;
		line-height: 1;
	}

	.tab-q {
		display: none;
		font-size: 0.95rem;
		line-height: 1.35;
	}

	@media (min-width: 768px) {
		.tab-q {
			display: block;
		}
	}

	.indicator {
		position: absolute;
		left: 0;
		bottom: -1px;
		width: calc(100% / 3);
		height: 3px;
		background: var(--color-signal);
		translate: calc(var(--i) * 100%) 0;
		transition: translate 400ms cubic-bezier(0.2, 0, 0, 1);
	}

	.seg {
		display: inline-flex;
		padding: 3px;
		border-radius: 999px;
		background: var(--color-line-2);
	}

	.seg button {
		min-height: 2.1rem;
		padding: 0 0.85rem;
		border-radius: 999px;
		font-size: 0.82rem;
		color: var(--color-ink-2);
		transition-property: background-color, color, scale;
		transition-duration: 150ms;
		transition-timing-function: ease-out;
	}

	.seg button.on {
		background: var(--color-sheet);
		color: var(--color-ink);
		box-shadow: 0 1px 2px rgba(22, 32, 58, 0.12);
	}

	.seg button:active {
		scale: 0.96;
	}

	.ln th,
	.ln td {
		padding: 0;
		font-weight: inherit;
	}

	.cell {
		display: flex;
		align-items: center;
		min-height: 2.75rem;
		padding: 0 1rem;
	}

	@media (min-width: 640px) {
		.cell {
			padding: 0 1.25rem;
		}
	}

	.ln + .ln th,
	.ln + .ln td {
		border-top: 1px solid var(--color-line-2);
	}

	.ln.group {
		background: var(--color-group);
		font-weight: 600;
	}

	.ln.total {
		background: var(--color-sheet);
		font-weight: 650;
	}

	.ln.item.sub th .cell {
		padding-left: 2.6rem;
		color: var(--color-ink-2);
	}

	.ln.item:not(.sub) th .cell {
		padding-left: 2.6rem;
	}

	.tree {
		display: inline-grid;
		place-items: center;
		width: 1rem;
		height: 1rem;
		margin-right: 0.6rem;
		border: 1px solid #cdbf9f;
		border-radius: 3px;
		font-size: 0.72rem;
		line-height: 1;
		color: var(--color-ink-2);
	}
</style>
