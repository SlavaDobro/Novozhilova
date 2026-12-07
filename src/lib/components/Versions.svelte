<script lang="ts">
	import { inview } from '#lib/motion.js';

	// схема листа: сколько строк и какие выделены
	const versions = [
		{
			who: 'Собственнику',
			text: 'Итоги на одной странице: остаток денег, прибыль, кто и сколько должен.',
			rows: [1, 0, 1, 0, 1, 2]
		},
		{
			who: 'Финансисту',
			text: 'Подробно по статьям, счетам и месяцам. Из любой суммы можно открыть документ.',
			rows: [1, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 1, 0, 0, 0, 2]
		},
		{
			who: 'Руководителю направления',
			text: 'Доходы и расходы его направления.',
			rows: [1, 0, 0, 3, 3, 0, 0, 2]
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

		<div class="sheets" use:inview={0.35}>
			{#each versions as v, i (v.who)}
				<figure class="item" style="--n: {i}">
					<div class="sheet" aria-hidden="true">
						{#each v.rows as kind, j}
							<span class="r k{kind}" style="--j: {j}"></span>
						{/each}
					</div>
					<figcaption>
						<span class="who">{v.who}</span>
						<span class="what">{v.text}</span>
					</figcaption>
				</figure>
			{/each}
		</div>
	</div>
</section>

<style>
	.versions {
		background: var(--color-brick);
		padding-block: clamp(5rem, 10vw, 9rem);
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
		gap: clamp(1.5rem, 3.5vw, 3.5rem);
		margin-top: clamp(3rem, 6vw, 5rem);
		align-items: start;
	}

	.item {
		margin: 0;
	}

	.sheet {
		display: flex;
		flex-direction: column;
		justify-content: flex-start;
		gap: 0.7rem;
		aspect-ratio: 1 / 1.25;
		padding: 12% 11%;
		background: #fff;
		box-shadow:
			0 1px 0 rgb(21 26 40 / 0.04),
			0 24px 48px -28px rgb(21 26 40 / 0.35);
	}

	/* строки отчёта: обычная, раздел, итог, участок направления */
	.r {
		display: block;
		height: 3px;
		width: 100%;
		background: #d9d6d2;
		transform-origin: left center;
	}

	.k1 {
		height: 6px;
		width: 62%;
		background: var(--color-ink);
		margin-top: 0.35rem;
	}

	.k2 {
		height: 6px;
		background: var(--color-ink);
		margin-top: auto;
	}

	.k3 {
		height: 10px;
		background: var(--color-red);
	}

	.item:first-child .r {
		height: 8px;
	}

	.item:first-child .k0 {
		background: #c3bfba;
	}

	/* при появлении строки заполняют лист сверху вниз: видно, насколько версии разной плотности */
	@media (prefers-reduced-motion: no-preference) {
		.r {
			transform: scaleX(0);
			transition: transform 0.5s var(--ease-out-soft);
			transition-delay: calc(var(--n) * 140ms + var(--j) * 35ms);
		}

		.sheets:global(.on) .r {
			transform: none;
		}
	}

	figcaption {
		margin-top: 1.25rem;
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
		max-width: 30ch;
	}

	@media (max-width: 767px) {
		.sheets {
			grid-template-columns: minmax(0, 1fr);
			gap: 2.75rem;
		}
		.item {
			display: grid;
			grid-template-columns: clamp(5.5rem, 28vw, 7.5rem) minmax(0, 1fr);
			gap: 1.25rem;
			align-items: start;
		}
		.sheet {
			gap: 0.3rem;
			padding: 10% 11%;
		}
		.item:first-child .sheet {
			gap: 0.45rem;
		}
		.item:nth-child(2) .sheet {
			gap: 0.26rem;
		}
		.r {
			height: 2px;
		}
		.k1,
		.k2 {
			height: 4px;
		}
		.k3 {
			height: 6px;
		}
		.item:first-child .r {
			height: 5px;
		}
		figcaption {
			margin-top: 0;
		}
	}
</style>
