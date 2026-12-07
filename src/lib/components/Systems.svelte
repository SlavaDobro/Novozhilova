<script lang="ts">
	const systems = [
		{ short: 'УНФ', full: 'Управление нашей фирмой' },
		{ short: 'УТ', full: 'Управление торговлей' },
		{ short: 'КА', full: 'Комплексная автоматизация' },
		{ short: 'ERP', full: 'ERP Управление предприятием' }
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
		padding-block: clamp(4.5rem, 9vw, 8rem);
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

	.body {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 1rem clamp(1.5rem, 4vw, 3.5rem);
		margin-top: clamp(2.5rem, 5vw, 4rem);
		padding-top: 1.5rem;
		border-top: 1px solid var(--color-line);
		max-width: 64rem;
		color: var(--color-ink-2);
	}

	@media (max-width: 767px) {
		.body {
			grid-template-columns: minmax(0, 1fr);
		}
	}
</style>
