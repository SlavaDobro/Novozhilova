<script lang="ts">
	import { onMount } from 'svelte';

	const chain = [
		{ who: 'Вы', what: 'рассказываете, какие цифры хотите видеть' },
		{ who: 'Я', what: 'пишу техническое задание' },
		{ who: 'Программист 1С', what: 'дорабатывает программу' }
	];

	let sign: HTMLElement;
	let stamped = $state(false);

	onMount(() => {
		const io = new IntersectionObserver(
			(e) => {
				if (e.some((x) => x.isIntersecting)) {
					stamped = true;
					io.disconnect();
				}
			},
			{ threshold: 0.9 }
		);
		io.observe(sign);
		return () => io.disconnect();
	});
</script>

<section id="programmer" class="grain on-dark bg-night py-24 text-white lg:py-36">
	<div class="wrap grid gap-16 lg:grid-cols-12 lg:gap-12">
		<div class="lg:col-span-6 lg:pr-8">
			<h2 class="display">Когда нужен программист, пишу ему&nbsp;ТЗ</h2>
			<p class="mt-7 max-w-[32rem] text-[1.0625rem] leading-relaxed text-white/72 lg:text-[1.15rem]">
				Иногда нужный отчёт не&nbsp;собрать настройками, и&nbsp;программу приходится дорабатывать.
				Я&nbsp;описываю задачу так, чтобы программисту 1С не&nbsp;пришлось переспрашивать: откуда брать
				данные, как выглядит отчёт, как проверить результат.
			</p>

			<ol class="chain mt-12">
				{#each chain as c, i}
					<li>
						<span class="n serif" aria-hidden="true">{i + 1}</span>
						<span>
							<span class="block font-[450] text-white">{c.who}</span>
							<span class="block text-white/65">{c.what}</span>
						</span>
					</li>
				{/each}
			</ol>

			<p class="mt-12 max-w-[32rem] border-l border-champagne/50 pl-5 text-white/80">
				Общение с&nbsp;программистом могу взять на&nbsp;себя: объясню задачу, отвечу на&nbsp;его вопросы
				и&nbsp;проверю готовый отчёт на&nbsp;ваших данных. Эта работа оплачивается отдельно.
			</p>
		</div>

		<div class="lg:col-span-6">
			<figure class="doc" aria-label="Пример технического задания">
				<div class="flex items-baseline justify-between gap-4 border-b border-line pb-4">
					<p class="serif text-[1.5rem] leading-none font-semibold text-ink">Техническое задание</p>
					<p class="num text-[0.8rem] text-ink-3">лист 1 из 3</p>
				</div>
				<p class="mt-5 text-[0.85rem] text-ink-3">Пример</p>
				<p class="serif mt-1 text-[1.75rem] leading-[1.1] font-medium text-ink">Отчёт «Маржа по&nbsp;направлениям»</p>

				<dl class="mt-7 space-y-5 text-[0.93rem] text-ink-2">
					<div>
						<dt class="font-[500] text-ink">1. Зачем нужен</dt>
						<dd class="mt-1">Собственник раз в&nbsp;месяц видит маржу по&nbsp;каждому направлению и&nbsp;сравнивает с&nbsp;планом.</dd>
					</div>
					<div>
						<dt class="font-[500] text-ink">2. Откуда данные</dt>
						<dd class="mt-1">Выручка из&nbsp;документов реализации, себестоимость по&nbsp;данным партионного учёта.</dd>
					</div>
					<div>
						<dt class="font-[500] text-ink">3. Как выглядит</dt>
						<dd class="mt-2">
							<span class="mini">
								<span class="mh">Направление</span><span class="mh r">Выручка</span><span class="mh r">Маржа</span>
								<span>Опт</span><span class="r num">1 420 000</span><span class="r num">23 %</span>
								<span>Розница</span><span class="r num">1 060 000</span><span class="r num">41 %</span>
							</span>
						</dd>
					</div>
					<div>
						<dt class="font-[500] text-ink">4. Как проверить</dt>
						<dd class="mt-1">Итог выручки совпадает с&nbsp;ОПиУ за&nbsp;тот&nbsp;же период до&nbsp;рубля.</dd>
					</div>
				</dl>

				<div class="mt-9 flex items-end justify-between gap-6 border-t border-line pt-5" bind:this={sign}>
					<p class="text-[0.85rem] text-ink-3">
						Составила<br /><span class="serif text-[1.35rem] text-ink italic">М.&nbsp;Новожилова</span>
					</p>
					<svg class="stamp" class:in={stamped} viewBox="0 0 120 120" aria-hidden="true">
						<defs>
							<path id="ring" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0" />
						</defs>
						<circle cx="60" cy="60" r="56" />
						<circle cx="60" cy="60" r="34" />
						<text><textPath href="#ring" startOffset="0">УПРАВЛЕНЧЕСКИЙ УЧЁТ · 1С · УПРАВЛЕНЧЕСКИЙ УЧЁТ · 1С ·</textPath></text>
						<text class="mid" x="60" y="64" text-anchor="middle">СВЕРЕНО</text>
					</svg>
				</div>
			</figure>
		</div>
	</div>
</section>

<style>
	.chain {
		display: grid;
		gap: 1.4rem;
	}

	.chain li {
		display: flex;
		gap: 1.1rem;
		align-items: flex-start;
	}

	.n {
		display: grid;
		place-items: center;
		width: 2.5rem;
		height: 2.5rem;
		flex-shrink: 0;
		border-radius: 999px;
		border: 1px solid rgb(203 181 140 / 0.45);
		color: var(--color-champagne);
		font-size: 1.25rem;
	}

	.chain li:nth-child(2) .n {
		background: var(--color-claret);
		border-color: var(--color-claret);
		color: #fff;
	}

	.doc {
		position: relative;
		margin: 0;
		padding: 1.75rem 1.5rem;
		border-radius: 3px;
		background: var(--color-sheet);
		color: var(--color-ink);
		box-shadow:
			0 50px 90px -40px rgb(0 0 0 / 0.7),
			0 2px 0 rgb(0 0 0 / 0.2);
	}

	@media (min-width: 640px) {
		.doc {
			padding: 2.5rem 2.5rem 2.25rem;
		}
	}

	@media (min-width: 1024px) {
		.doc {
			rotate: 1deg;
		}
	}

	.mini {
		display: grid;
		grid-template-columns: 1fr auto auto;
		border: 1px solid var(--color-line);
		border-radius: 2px;
		overflow: hidden;
		font-size: 0.85rem;
	}

	.mini > span {
		padding: 0.5rem 0.75rem;
		border-top: 1px solid var(--color-line-2);
	}

	.mini .mh {
		border-top: 0;
		background: var(--color-group);
		color: var(--color-ink);
		font-weight: 450;
	}

	.mini .r {
		white-space: nowrap;
		text-align: right;
	}

	/* штамп «Сверено»: опускается на лист, когда документ виден */
	.stamp {
		width: 6.5rem;
		height: 6.5rem;
		flex-shrink: 0;
		color: var(--color-claret);
		rotate: -12deg;
		opacity: 0;
		scale: 1.35;
		transition:
			opacity 180ms ease-out 250ms,
			scale 380ms cubic-bezier(0.3, 0, 0.1, 1) 250ms;
	}

	.stamp.in {
		opacity: 0.85;
		scale: 1;
	}

	.stamp circle {
		fill: none;
		stroke: currentColor;
		stroke-width: 2;
	}

	.stamp circle + circle {
		stroke-width: 1;
	}

	.stamp text {
		fill: currentColor;
		font-family: var(--font-sans);
		font-size: 9px;
		font-weight: 600;
		letter-spacing: 0.06em;
	}

	.stamp .mid {
		font-size: 12.5px;
		letter-spacing: 0.08em;
	}
</style>
