<script lang="ts">
	const systems = [
		{ short: 'УНФ', name: '1С:Управление нашей фирмой', note: 'Малый бизнес: деньги, продажи, склад и производство в одной базе' },
		{ short: 'УТ', name: '1С:Управление торговлей', note: 'Торговля и склад: закупки, продажи, расчёты с контрагентами' },
		{ short: 'КА', name: '1С:Комплексная автоматизация', note: 'Несколько организаций, финансы, казначейство и бюджеты' },
		{ short: 'ERP', name: '1С:ERP Управление предприятием', note: 'Производство и крупный бизнес со сложной финансовой моделью' },
		{ short: 'Отраслевые', name: 'Решения на базе типовых 1С', note: 'Общепит, строительство, медицина и другие отрасли' }
	];
</script>

<section id="systems" class="py-20 lg:py-32">
	<div class="wrap grid gap-12 lg:grid-cols-12">
		<div class="lg:col-span-4">
			<div class="lg:sticky lg:top-28">
				<h2 class="h2">Работаю в&nbsp;любой 1С</h2>
				<p class="lead mt-5 max-w-[26rem]">
					Одна и&nbsp;та&nbsp;же задача в&nbsp;разных конфигурациях и&nbsp;версиях решается по-разному.
					Где-то достаточно настроить то, что уже есть в&nbsp;программе, где-то нужна доработка.
					Это я&nbsp;выясняю до&nbsp;начала работы.
				</p>
			</div>
		</div>

		<ul class="lg:col-span-8">
			{#each systems as s}
				<li class="sys">
					<span class="sys-short" class:long={s.short.length > 4}>{s.short}</span>
					<span class="sys-text">
						<span class="block font-medium">{s.name}</span>
						<span class="mt-1 block text-ink-2">{s.note}</span>
					</span>
				</li>
			{/each}
		</ul>
	</div>
</section>

<style>
	.sys {
		display: grid;
		gap: 0.5rem 2rem;
		padding: 1.5rem 0;
		border-top: 1px solid var(--color-line);
	}

	.sys:last-child {
		border-bottom: 1px solid var(--color-line);
	}

	@media (min-width: 768px) {
		.sys {
			grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
			align-items: center;
			padding: 1.75rem 0;
		}
	}

	.sys-short {
		font-size: clamp(3rem, 2rem + 5vw, 5.5rem);
		font-weight: 650;
		letter-spacing: -0.05em;
		line-height: 0.9;
		color: var(--color-ink);
	}

	.sys-short.long {
		font-size: clamp(2.4rem, 1.4rem + 3.6vw, 4.2rem);
		letter-spacing: -0.045em;
	}

	.sys-text {
		max-width: 24rem;
	}
</style>
