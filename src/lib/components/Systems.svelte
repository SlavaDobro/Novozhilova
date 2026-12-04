<script lang="ts">
	const systems = [
		{ short: 'УНФ', name: '1С:Управление нашей фирмой', note: 'Небольшие компании, где продажи, склад, производство и деньги ведутся в одной базе.' },
		{ short: 'УТ', name: '1С:Управление торговлей', note: 'Торговля: закупки, склад, продажи, расчёты с контрагентами.' },
		{ short: 'КА', name: '1С:Комплексная автоматизация', note: 'Когда организаций несколько и нужен общий финансовый учёт.' },
		{ short: 'ERP', name: '1С:ERP Управление предприятием', note: 'Производство и крупные компании.' },
		{ short: 'Отраслевые', name: 'Решения на базе типовых конфигураций', note: 'Общепит, строительство, медицина и другие. Механизмы отчётов в них те же, что в типовых.' }
	];
</script>

<section id="systems" class="bg-sheet py-24 lg:py-36">
	<div class="wrap grid gap-14 lg:grid-cols-12 lg:gap-10">
		<div class="lg:col-span-4">
			<div class="lg:sticky lg:top-32">
				<h2 class="display">Работаю в&nbsp;любой 1С</h2>
				<p class="lead mt-6 max-w-[25rem]">
					Одна и&nbsp;та&nbsp;же настройка в&nbsp;УНФ и&nbsp;в&nbsp;ERP делается разными средствами. Даже версии одной
					конфигурации отличаются меню и&nbsp;набором отчётов. Поэтому сначала смотрю вашу базу и&nbsp;только потом
					говорю, что можно сделать.
				</p>
			</div>
		</div>

		<ul class="lg:col-span-8">
			{#each systems as s}
				<li class="sys">
					<span class="sys-short serif" class:long={s.short.length > 4}>{s.short}</span>
					<span class="sys-text">
						<span class="block text-[1.02rem] font-[450]">{s.name}</span>
						<span class="mt-1.5 block text-ink-2">{s.note}</span>
					</span>
				</li>
			{/each}
		</ul>
	</div>
</section>

<style>
	.sys {
		display: grid;
		gap: 0.75rem 2.5rem;
		padding: 1.75rem 0 2rem;
		border-top: 1px solid var(--color-line);
	}

	.sys:last-child {
		border-bottom: 1px solid var(--color-line);
	}

	@media (min-width: 768px) {
		.sys {
			grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
			align-items: end;
			padding: 2.25rem 0;
		}
	}

	.sys-short {
		font-size: clamp(4rem, 2.6rem + 6vw, 7.5rem);
		font-weight: 500;
		line-height: 0.8;
		letter-spacing: -0.02em;
		color: var(--color-ink);
	}

	.sys-short.long {
		font-size: clamp(3rem, 1.8rem + 4.6vw, 5.6rem);
	}

	.sys-text {
		max-width: 24rem;
		padding-bottom: 0.25rem;
	}
</style>
