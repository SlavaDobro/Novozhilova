<script lang="ts">
	import { reports } from '#lib/reports.js';
	import { money } from '#lib/site.js';
	import { fade, fly } from 'svelte/transition';
	import { flip } from 'svelte/animate';
	import { cubicOut } from 'svelte/easing';
	import { onMount } from 'svelte';
	import { ms } from '#lib/motion.js';

	let active = $state(0);
	let detailed = $state(true);
	let progress = $state(0);
	let desk = $state(false);
	let story: HTMLDivElement;
	let tabEls: HTMLButtonElement[] = $state([]);

	const r = $derived(reports[active]);
	const lines = $derived(r.lines.filter((l) => detailed || !l.detail));
	const railScale = $derived(desk ? `1 ${progress}` : `${(active + 1) / reports.length} 1`);

	function measure() {
		if (!desk || !story) return;
		const rect = story.getBoundingClientRect();
		const total = story.offsetHeight - window.innerHeight;
		const p = Math.min(1, Math.max(0, -rect.top / total));
		progress = p;
		const next = Math.min(reports.length - 1, Math.floor(p * reports.length * 0.9999));
		if (next !== active) active = next;
	}

	function go(i: number) {
		if (!desk) {
			active = i;
			return;
		}
		// на ПК каждый отчёт занимает свой участок прокрутки: едем к его середине
		const top = story.getBoundingClientRect().top + window.scrollY;
		const total = story.offsetHeight - window.innerHeight;
		const target = top + ((i + 0.5) / reports.length) * total;
		const lenis = (window as unknown as { __lenis?: { scrollTo(t: number): void } }).__lenis;
		if (lenis) lenis.scrollTo(target);
		else window.scrollTo({ top: target, behavior: ms(1) ? 'smooth' : 'auto' });
	}

	function onTabKey(e: KeyboardEvent) {
		const n = reports.length;
		let next = active;
		if (e.key === 'ArrowRight' || e.key === 'ArrowDown') next = (active + 1) % n;
		else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') next = (active - 1 + n) % n;
		else if (e.key === 'Home') next = 0;
		else if (e.key === 'End') next = n - 1;
		else return;
		e.preventDefault();
		active = next;
		go(next);
		tabEls[next]?.focus();
	}

	onMount(() => {
		const mq = window.matchMedia('(min-width: 1024px)');
		const set = () => {
			desk = mq.matches;
			requestAnimationFrame(measure);
		};
		set();
		mq.addEventListener('change', set);
		return () => mq.removeEventListener('change', set);
	});
</script>

<svelte:window onscroll={measure} onresize={measure} />

<section id="reports" class="bg-porcelain pt-24 lg:pt-36">
	<div class="wrap grid gap-6 lg:grid-cols-12 lg:items-end">
		<h2 class="display lg:col-span-7">Три отчёта, по&nbsp;которым видно весь бизнес</h2>
		<p class="lead lg:col-span-5 lg:pb-2">
			Каждый делаю в&nbsp;двух версиях: короткая для собственника, подробная для финансиста или
			бухгалтера. Обе считаются из&nbsp;одних и&nbsp;тех&nbsp;же данных.
		</p>
	</div>

	<div class="story" bind:this={story}>
		<div class="stage">
			<div class="wrap grid gap-10 lg:grid-cols-12 lg:gap-14">
				<!-- левая колонка: названия отчётов и описание -->
				<div class="lg:col-span-5">
					<div class="names" role="tablist" aria-label="Отчёты" tabindex="-1" onkeydown={onTabKey}>
						<span class="rail" aria-hidden="true"><span style:scale={railScale}></span></span>
						{#each reports as rep, i}
							<button
								bind:this={tabEls[i]}
								type="button"
								role="tab"
								id="tab-{rep.id}"
								aria-controls="panel-{rep.id}"
								aria-selected={active === i}
								tabindex={active === i ? 0 : -1}
								class="name serif"
								class:on={active === i}
								onclick={() => go(i)}
							>
								{rep.tab}
							</button>
						{/each}
					</div>

					<div class="detail" id="panel-{r.id}" role="tabpanel" aria-labelledby="tab-{r.id}">
						{#key r.id}
							<div in:fly={{ y: 12, duration: ms(420), delay: ms(120), easing: cubicOut }}>
								<h3 class="serif text-[1.85rem] leading-[1.1] font-medium lg:text-[2.1rem]">{r.question}</h3>
								<p class="mt-4 max-w-[30rem] text-ink-2">{r.text}</p>
								<p class="mt-7 text-[0.85rem] text-ink-3">Что настраиваю</p>
								<ul class="mt-2 max-w-[30rem] border-t border-line">
									{#each r.setup as s}
										<li class="border-b border-line py-3 text-[0.97rem] text-ink-2">{s}</li>
									{/each}
								</ul>
							</div>
						{/key}
					</div>
				</div>

				<!-- правая колонка: лист отчёта -->
				<div class="lg:col-span-7">
					<div class="sheet">
						<div class="flex flex-wrap items-end justify-between gap-4 border-b border-line-2 px-5 pt-6 pb-5 sm:px-7">
							<div>
								<p class="serif text-[1.55rem] leading-none font-semibold">{r.title}</p>
								<p class="mt-2 text-[0.85rem] text-ink-3">{r.period}, пример с&nbsp;условными цифрами</p>
							</div>
							<div class="seg" role="group" aria-label="Версия отчёта">
								<button type="button" aria-pressed={!detailed} class:on={!detailed} onclick={() => (detailed = false)}>
									Для собственника
								</button>
								<button type="button" aria-pressed={detailed} class:on={detailed} onclick={() => (detailed = true)}>
									Подробно
								</button>
							</div>
						</div>

						<ul class="body" aria-label="{r.title}, {r.period}, суммы в рублях">
							{#each lines as l (l.label)}
								<li
									class="ln {l.kind}"
									class:sub={l.detail}
									animate:flip={{ duration: ms(520), easing: cubicOut }}
									in:fade={{ duration: ms(260), delay: ms(140) }}
									out:fade={{ duration: ms(120) }}
								>
									<span class="lbl">
										{#if l.kind === 'group'}<span class="tree" aria-hidden="true">{detailed ? '−' : '+'}</span>{/if}{l.label}
									</span>
									<span class="num val" class:neg={typeof l.value === 'number' && l.value < 0}>
										{typeof l.value === 'number' ? money(l.value) : l.value}
									</span>
								</li>
							{/each}
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<style>
	.story {
		padding: 3.5rem 0 6rem;
	}

	@media (min-width: 1024px) {
		.story {
			height: 330vh;
			padding: 0;
			margin-top: 2rem;
		}
		.stage {
			position: sticky;
			top: 0;
			height: 100svh;
			display: flex;
			align-items: center;
			padding-top: 4.5rem;
		}
	}

	/* --- названия отчётов --- */
	.names {
		position: relative;
		display: flex;
		flex-wrap: wrap;
		gap: 0.5rem 1.5rem;
		padding-bottom: 1rem;
		margin-bottom: 2rem;
	}

	.name {
		font-size: clamp(2.2rem, 1.5rem + 3vw, 3.4rem);
		line-height: 1;
		font-weight: 500;
		color: rgb(18 26 46 / 0.32);
		transition: color 250ms ease-out;
	}

	.name.on {
		color: var(--color-ink);
	}

	@media (hover: hover) {
		.name:not(.on):hover {
			color: rgb(18 26 46 / 0.6);
		}
	}

	.rail {
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: var(--color-line);
	}

	.rail span {
		position: absolute;
		inset: 0;
		background: var(--color-claret);
		transform-origin: left;
		transition: scale 300ms var(--ease-out-soft);
	}

	@media (min-width: 1024px) {
		.names {
			flex-direction: column;
			flex-wrap: nowrap;
			align-items: flex-start;
			gap: 0.35rem;
			padding: 0 0 0 1.75rem;
			margin-bottom: 2.75rem;
		}
		.name {
			font-size: clamp(3.4rem, 1.5rem + 3vw, 4.4rem);
		}
		.rail {
			right: auto;
			top: 0.4rem;
			bottom: 0.4rem;
			width: 1px;
			height: auto;
		}
		.rail span {
			transform-origin: top;
			transition: none;
		}
	}

	/* --- лист отчёта --- */
	.sheet {
		background: var(--color-sheet);
		border-radius: 4px;
		box-shadow:
			0 1px 0 rgb(13 20 36 / 0.04),
			0 30px 70px -40px rgb(13 20 36 / 0.45);
	}

	.body {
		position: relative;
		padding: 0.5rem 0.5rem 0.75rem;
	}

	@media (min-width: 1024px) {
		.body {
			min-height: calc(14 * 2.5rem + 1.25rem);
		}
	}

	.ln {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 1rem;
		min-height: 2.5rem;
		padding: 0 0.85rem;
		border-radius: 2px;
		font-size: 0.93rem;
	}

	@media (min-width: 640px) {
		.ln {
			padding: 0 1.25rem;
			font-size: 0.97rem;
		}
	}

	.ln.group {
		background: var(--color-group);
		font-weight: 500;
	}

	.ln.total {
		font-weight: 550;
		box-shadow: inset 0 1px 0 var(--color-line-2);
	}

	.ln.item .lbl {
		padding-left: 1.55rem;
	}

	.ln.item.sub .lbl {
		color: var(--color-ink-2);
	}

	.val.neg {
		color: var(--color-claret);
	}

	.tree {
		display: inline-grid;
		place-items: center;
		width: 0.95rem;
		height: 0.95rem;
		margin-right: 0.6rem;
		border: 1px solid #cdbf9f;
		border-radius: 2px;
		font-size: 0.7rem;
		line-height: 1;
		color: var(--color-ink-2);
		vertical-align: 0.06em;
	}

	.seg {
		display: inline-flex;
		padding: 3px;
		border-radius: 4px;
		background: var(--color-porcelain);
	}

	.seg button {
		min-height: 2.25rem;
		padding: 0 0.9rem;
		border-radius: 3px;
		font-size: 0.84rem;
		color: var(--color-ink-2);
		transition-property: background-color, color, scale, box-shadow;
		transition-duration: 150ms;
		transition-timing-function: ease-out;
	}

	.seg button.on {
		background: var(--color-sheet);
		color: var(--color-ink);
		box-shadow: 0 1px 2px rgb(13 20 36 / 0.12);
	}

	.seg button:active {
		scale: 0.96;
	}
</style>
