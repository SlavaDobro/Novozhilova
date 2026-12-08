<script lang="ts">
	const systems = [
		{ short: 'УНФ', full: 'Управление нашей фирмой' },
		{ short: 'УТ', full: 'Управление торговлей' },
		{ short: 'КА', full: 'Комплексная автоматизация' },
		{ short: 'ERP', full: 'ERP Управление предприятием' }
	];

	const checklist = [
		'Конфигурацию и релиз',
		'Как сейчас заведены статьи',
		'Есть ли доработки и кто их делал',
		'Откуда приходят платежи: банк, касса, эквайринг'
	];
</script>

<section id="systems" class="systems on-brick">
	<div class="wrap">
		<p class="rubric">Конфигурации</p>
		<h2 class="sr-only">С какими конфигурациями 1С я работаю</h2>

		<ul class="names">
			{#each systems as s (s.short)}
				<li>
					<span class="short serif">{s.short}</span>
					<span class="full">{s.full}</span>
				</li>
			{/each}
		</ul>

		<!-- вторая строка набора: «и отраслевые» и газетная врезка рядом, в потоке; если места мало, врезка уходит ниже -->
		<div class="row2">
			<p class="industry">
				<span class="short serif">и&nbsp;отраслевые</span>
				<span class="full">решения на&nbsp;их&nbsp;основе</span>
			</p>

			<aside class="note" aria-labelledby="systems-note">
				<p id="systems-note" class="note-title serif">Перед началом смотрю в&nbsp;базе</p>
				<ul class="checks">
					{#each checklist as line (line)}
						<li>{line}</li>
					{/each}
				</ul>
			</aside>
		</div>

		<div class="body">
			<p>
				Отчёты в&nbsp;1С устроены по-разному в&nbsp;зависимости от&nbsp;конфигурации и&nbsp;релиза. Где-то нужный отчёт есть
				в&nbsp;стандартной поставке, где-то его приходится настраивать. Поэтому сначала я&nbsp;смотрю вашу базу и&nbsp;только
				потом говорю, что и&nbsp;как можно сделать.
			</p>
			<p>
				Если стандартных возможностей не&nbsp;хватит, скажу об&nbsp;этом до&nbsp;начала работы. Доработку можно заказать
				у&nbsp;программиста, задание для него я&nbsp;напишу сама.
			</p>
		</div>
	</div>
</section>

<style>
	.systems {
		background: var(--color-brick);
		padding-block: var(--space-section);
	}

	.names {
		list-style: none;
		padding: 0;
		margin: 1.5rem 0 0;
		display: flex;
		flex-wrap: wrap;
		align-items: flex-end;
		gap: 1.5rem clamp(1.75rem, 4.5vw, 4.5rem);
	}

	.names li,
	.industry {
		display: flex;
		flex-direction: column;
	}

	.short {
		font-size: clamp(3.5rem, 1.6rem + 7vw, 9.5rem);
		line-height: 0.9;
		letter-spacing: -0.02em;
	}

	.full {
		margin-top: 0.75rem;
		font-size: 0.9375rem;
		color: var(--color-ink-2);
	}

	.row2 {
		display: flex;
		flex-wrap: wrap;
		align-items: flex-end;
		justify-content: space-between;
		gap: 2.5rem clamp(2rem, 5vw, 5rem);
		margin-top: 1.5rem;
	}

	.industry {
		margin: 0;
	}

	.industry .short {
		color: var(--color-red);
		font-size: min(clamp(3.5rem, 1.6rem + 7vw, 8rem), 12.5vw);
	}

	/* врезка как в газете: толстая линия сверху, заголовок, тонкие линейки между пунктами */
	.note {
		flex: 0 1 22rem;
		min-width: min(100%, 17rem);
		border-top: 4px solid var(--color-ink);
		padding-top: 0.85rem;
	}

	.note-title {
		font-size: 1.375rem;
		line-height: 1.15;
	}

	.checks {
		list-style: none;
		padding: 0;
		margin: 0.75rem 0 0;
	}

	.checks li {
		display: grid;
		grid-template-columns: 1.1rem minmax(0, 1fr);
		gap: 0.75rem;
		padding-block: 0.55rem;
		border-top: 1px solid var(--color-line);
		font-size: 0.9375rem;
		line-height: 1.4;
	}

	/* квадрат с галочкой, как в бумажном чек-листе */
	.checks li::before {
		content: '';
		width: 1.1rem;
		height: 1.1rem;
		margin-top: 0.1rem;
		border: 1.5px solid var(--color-red);
		background: no-repeat center / 0.75rem
			url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath d='M2 6.4 4.8 9 10 3' fill='none' stroke='%23cf2129' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
	}

	/* две газетные колонки с линейкой между ними */
	.body {
		columns: 2;
		column-gap: clamp(2rem, 5vw, 4rem);
		column-rule: 1px solid var(--color-line);
		margin-top: clamp(2.5rem, 5vw, 3.5rem);
		padding-top: 1.5rem;
		border-top: 1px solid var(--color-line);
		max-width: 72rem;
		color: var(--color-ink-2);
	}

	.body p {
		break-inside: avoid;
	}

	.body p + p {
		margin-top: 1em;
	}

	/* телефон: названия парами, а не по одному в строку, так блок вдвое короче */
	@media (max-width: 639px) {
		.names {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			align-items: start;
			gap: 1.75rem 1rem;
		}
		.full {
			margin-top: 0.5rem;
			font-size: 0.875rem;
			line-height: 1.35;
		}
		.row2 {
			margin-top: 1.75rem;
		}
	}

	@media (max-width: 767px) {
		.body {
			columns: 1;
		}
		.note {
			flex-basis: 100%;
		}
	}
</style>
