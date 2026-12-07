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
			<li class="industry">
				<span class="short serif">и&nbsp;отраслевые</span>
				<span class="full">решения на&nbsp;их&nbsp;основе</span>
			</li>
		</ul>

		<div class="lower">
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

		<!-- листок из блокнота: что Марина проверяет до того, как назвать сроки -->
		<aside class="note" aria-labelledby="systems-note">
			<p id="systems-note" class="note-title serif">Перед началом смотрю в&nbsp;базе</p>
			<ul class="checks">
				{#each checklist as line (line)}
					<li>{line}</li>
				{/each}
			</ul>
		</aside>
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

	.names li {
		display: flex;
		flex-direction: column;
	}

	.short {
		font-size: clamp(3.5rem, 1.6rem + 7vw, 9.5rem);
		line-height: 0.9;
		letter-spacing: -0.02em;
	}

	.industry .short {
		color: var(--color-red);
		font-size: min(clamp(3.5rem, 1.6rem + 7vw, 9.5rem), 12.5vw);
	}

	.full {
		margin-top: 0.75rem;
		font-size: 0.9375rem;
		color: var(--color-ink-2);
	}

	.lower {
		display: grid;
		grid-template-columns: minmax(0, 1fr) minmax(17rem, 23rem);
		gap: 2rem clamp(2rem, 5vw, 5rem);
		align-items: start;
		margin-top: clamp(2.5rem, 5vw, 4rem);
		padding-top: 1.5rem;
		border-top: 1px solid var(--color-line);
	}

	.body {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 1rem clamp(1.5rem, 4vw, 3.5rem);
		color: var(--color-ink-2);
	}

	/* белый листок, чуть повёрнут, будто положен поверх разворота */
	.note {
		background: #fff;
		padding: 1.5rem 1.5rem 1.25rem;
		rotate: -1.2deg;
		box-shadow: 0 18px 40px -26px rgb(21 26 40 / 0.4);
	}

	.note-title {
		font-size: 1.375rem;
		line-height: 1.15;
	}

	.checks {
		list-style: none;
		padding: 0;
		margin: 1rem 0 0;
	}

	.checks li {
		display: grid;
		grid-template-columns: 1.1rem minmax(0, 1fr);
		gap: 0.75rem;
		padding-block: 0.6rem;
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

	/* на широком экране листок поднимается в пустоту справа от «и отраслевые» и ложится поверх линии */
	@media (min-width: 1360px) {
		.note {
			margin-top: -13rem;
		}
	}

	@media (max-width: 1023px) {
		.lower {
			grid-template-columns: minmax(0, 1fr);
		}
		.note {
			max-width: 26rem;
			rotate: -0.8deg;
		}
	}

	@media (max-width: 767px) {
		.body {
			grid-template-columns: minmax(0, 1fr);
		}
	}
</style>
