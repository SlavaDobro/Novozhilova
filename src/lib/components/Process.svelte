<script lang="ts">
	const steps = [
		{ t: 'Смотрю вашу базу', d: 'Какая конфигурация и версия, как сейчас ведётся учёт, где расходятся цифры.' },
		{ t: 'Решаем, какие нужны отчёты', d: 'На какие вопросы они должны отвечать и нужен ли разрез по направлениям или проектам.' },
		{ t: 'Настраиваю', d: 'Привожу в порядок справочники и собираю отчёты. Если без доработки никак, пишу ТЗ.' },
		{ t: 'Сверяем и передаю', d: 'Проверяем отчёты на ваших данных за прошлые месяцы. Показываю, где что смотреть.' }
	];
</script>

<section id="process" class="bg-porcelain py-24 lg:py-36">
	<div class="wrap">
		<h2 class="display max-w-[14ch]">Как идёт работа</h2>

		<ol class="steps mt-14 lg:mt-20">
			{#each steps as s, i}
				<li class="step">
					<span class="step-n serif" aria-hidden="true">{i + 1}</span>
					<h3 class="mt-6 text-[1.15rem] leading-snug font-[500]">{s.t}</h3>
					<p class="mt-2 text-ink-2">{s.d}</p>
				</li>
			{/each}
		</ol>
	</div>
</section>

<style>
	.steps {
		display: grid;
		gap: 0;
	}

	@media (min-width: 640px) {
		.steps {
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 0 2.5rem;
		}
	}

	@media (min-width: 1024px) {
		.steps {
			grid-template-columns: repeat(4, minmax(0, 1fr));
		}
	}

	.step {
		padding: 2rem 0 2.5rem;
		border-top: 1px solid var(--color-line);
	}

	.step-n {
		display: block;
		font-size: clamp(4rem, 3rem + 3vw, 5.75rem);
		line-height: 0.8;
		font-weight: 400;
		font-feature-settings: 'onum' 1;
		color: var(--color-claret);
	}
</style>
