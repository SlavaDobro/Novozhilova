<script lang="ts">
	import { inview } from '#lib/motion.js';

	// строки листа: h — раздел, s — вложенная строка, t — итог, a — акцент; цифры сходятся между версиями
	type Row = { label: string; value: string; kind?: 'h' | 's' | 't' | 'a' };

	const versions: { who: string; text: string; title: string; big?: boolean; rows: Row[] }[] = [
		{
			who: 'Собственнику',
			text: 'Итоги на одной странице: остаток денег, прибыль, кто и сколько должен.',
			title: 'Сводка за октябрь',
			big: true,
			rows: [
				{ label: 'Деньги на счетах', value: '1 294 600' },
				{ label: 'Прибыль за месяц', value: '412 300', kind: 'a' },
				{ label: 'Нам должны', value: '2 400 000' },
				{ label: 'Мы должны', value: '2 830 000' }
			]
		},
		{
			who: 'Финансисту',
			text: 'Подробно по статьям, счетам и месяцам. Из любой суммы можно открыть документ.',
			title: 'ДДС за октябрь',
			rows: [
				{ label: 'Остаток на начало', value: '842 300', kind: 'h' },
				{ label: 'Поступления', value: '6 568 900', kind: 'h' },
				{ label: 'От покупателей', value: '6 418 900', kind: 's' },
				{ label: 'Возврат займа', value: '150 000', kind: 's' },
				{ label: 'Выплаты', value: '6 116 600', kind: 'h' },
				{ label: 'Поставщикам', value: '3 912 400', kind: 's' },
				{ label: 'Зарплата', value: '1 286 000', kind: 's' },
				{ label: 'Налоги', value: '512 700', kind: 's' },
				{ label: 'Аренда', value: '240 000', kind: 's' },
				{ label: 'Реклама', value: '165 500', kind: 's' },
				{ label: 'Остаток на конец', value: '1 294 600', kind: 't' }
			]
		},
		{
			who: 'Руководителю направления',
			text: 'Доходы и расходы его направления.',
			title: 'Направление «Опт»',
			rows: [
				{ label: 'Выручка', value: '4 120 000' },
				{ label: 'Себестоимость', value: '3 213 600' },
				{ label: 'Маржа, 22%', value: '906 400', kind: 'a' },
				{ label: 'Расходы направления', value: '310 000' },
				{ label: 'Результат', value: '596 400', kind: 't' }
			]
		}
	];
</script>

<section id="versions" class="versions on-brick">
	<div class="wrap">
		<div class="head">
			<p class="rubric">Версии отчётов</p>
			<h2 class="headline">Один отчёт, три версии</h2>
			<p class="lead">
				Собственнику обычно хватает итогов, финансисту нужна расшифровка, руководителю направления нужны только
				его цифры. Я&nbsp;настраиваю несколько вариантов одного отчёта на&nbsp;одних и&nbsp;тех&nbsp;же данных, поэтому итоги
				в&nbsp;них совпадают.
			</p>
		</div>

		<div class="sheets" use:inview={0.25}>
			{#each versions as v, i (v.who)}
				<figure class="item" style="--n: {i}">
					<figcaption>
						<span class="who">{v.who}</span>
						<span class="what">{v.text}</span>
					</figcaption>
					<!-- лист-пример: цифры выдуманные, но остаток денег одинаковый в двух версиях -->
					<div class="sheet" class:big={v.big} aria-hidden="true">
						<p class="title">{v.title}</p>
						{#each v.rows as r, j (r.label)}
							<p class="row {r.kind ?? ''}" style="--j: {j}">
								<span class="label">{r.label}</span>
								<span class="value num">{r.value}</span>
							</p>
						{/each}
					</div>
				</figure>
			{/each}
		</div>
		<p class="footnote">
			Цифры условные. Остаток денег 1&nbsp;294&nbsp;600 одинаковый у&nbsp;собственника и&nbsp;финансиста: обе версии строятся
			по&nbsp;одним и&nbsp;тем&nbsp;же документам.
		</p>
	</div>
</section>

<style>
	.versions {
		background: var(--color-brick);
		padding-block: var(--space-section);
	}

	.head {
		max-width: 50rem;
	}

	.lead {
		margin-top: 1.5rem;
	}

	.sheets {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: clamp(1.5rem, 3vw, 3rem);
		margin-top: clamp(2.5rem, 5vw, 4rem);
		align-items: start;
	}

	.item {
		margin: 0;
		display: flex;
		flex-direction: column;
	}

	figcaption {
		min-height: 6.5rem;
	}

	.who {
		display: block;
		font-family: var(--font-serif);
		font-size: clamp(1.5rem, 1.1rem + 1vw, 2rem);
		line-height: 1.1;
	}

	.what {
		display: block;
		margin-top: 0.5rem;
		color: var(--color-ink-2);
		max-width: 32ch;
	}

	/* сноска внизу полосы, как в журнале */
	.footnote {
		margin-top: clamp(2rem, 4vw, 3rem);
		padding-top: 0.75rem;
		border-top: 1px solid var(--color-line);
		max-width: 46rem;
		font-size: 0.875rem;
		color: var(--color-ink-2);
	}

	.sheet {
		margin-top: 1.25rem;
		padding: 1.4rem 1.5rem 1.5rem;
		background: #fff;
		font-size: clamp(0.8125rem, 0.72rem + 0.2vw, 0.9375rem);
		line-height: 1.35;
		box-shadow:
			0 1px 0 rgb(21 26 40 / 0.04),
			0 24px 48px -28px rgb(21 26 40 / 0.35);
	}

	.title {
		padding-bottom: 0.7rem;
		margin-bottom: 0.35rem;
		border-bottom: 2px solid var(--color-ink);
		font-family: var(--font-serif);
		font-size: 1.25em;
		line-height: 1.15;
	}

	.row {
		display: flex;
		justify-content: space-between;
		align-items: baseline;
		gap: 1rem;
		padding-block: 0.32rem;
		border-bottom: 1px solid var(--color-line);
	}

	.value {
		white-space: nowrap;
	}

	.h {
		font-weight: 600;
		margin-top: 0.25rem;
	}

	.s {
		padding-left: 0.9rem;
		color: var(--color-ink-2);
	}

	.t {
		margin-top: 0.25rem;
		border-top: 2px solid var(--color-ink);
		border-bottom: 0;
		font-weight: 600;
	}

	.a .value {
		color: var(--color-red-deep);
		font-weight: 600;
	}

	/* версия собственника: четыре крупные цифры, подписи над ними */
	.big .row {
		flex-direction: column;
		align-items: flex-start;
		gap: 0.15rem;
		padding-block: 0.7rem;
	}

	.big .label {
		color: var(--color-ink-2);
	}

	.big .value {
		font-family: var(--font-serif);
		font-size: 1.9em;
		line-height: 1;
		font-weight: 400;
		color: var(--color-ink);
	}

	.big .a .value {
		color: var(--color-red-deep);
	}

	.big .row:last-child {
		border-bottom: 0;
		padding-bottom: 0;
	}

	/* строки проявляются сверху вниз, листы по очереди: видно, что версии разной глубины */
	@media (prefers-reduced-motion: no-preference) {
		.row,
		.title {
			clip-path: inset(0 100% 0 0);
			transition: clip-path 0.5s var(--ease-out-soft);
			transition-delay: calc(var(--n) * 140ms + var(--j, -1) * 45ms + 60ms);
		}

		.sheets:global(.on) .row,
		.sheets:global(.on) .title {
			clip-path: inset(0);
		}
	}

	@media (max-width: 1023px) {
		.sheets {
			grid-template-columns: minmax(0, 1fr);
			gap: 2.75rem;
			max-width: 34rem;
		}
		figcaption {
			min-height: 0;
		}
		.sheet {
			margin-top: 1rem;
			padding: 1.1rem 1.15rem 1.25rem;
		}
	}
</style>
