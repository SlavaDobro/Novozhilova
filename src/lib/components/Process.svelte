<script lang="ts">
	const steps = [
		{ t: 'Смотрю вашу базу', d: 'Какая конфигурация и версия, как сейчас ведётся учёт, где теряются цифры.' },
		{ t: 'Договариваемся об отчётах', d: 'Какие вопросы вы хотите закрывать и в каком разрезе: по направлениям, проектам, точкам.' },
		{ t: 'Настраиваю справочники и отчёты', d: 'Статьи, правила разнесения, нужные версии отчётов. Если нужна доработка, пишу ТЗ.' },
		{ t: 'Сверяем и передаю', d: 'Проверяем цифры на ваших данных, показываю, как пользоваться отчётами.' }
	];
</script>

<section id="process" class="py-20 lg:py-32">
	<div class="wrap">
		<h2 class="h2 max-w-[16ch]">Как проходит работа</h2>

		<ol class="mt-12 grid gap-0 sm:grid-cols-2 lg:mt-16 lg:grid-cols-4">
			{#each steps as s, i}
				<li class="step">
					<span class="num step-n" aria-hidden="true">{i + 1}</span>
					<h3 class="mt-5 text-[1.2rem] leading-snug font-semibold tracking-[-0.015em]">{s.t}</h3>
					<p class="mt-2 text-ink-2">{s.d}</p>
				</li>
			{/each}
		</ol>
	</div>
</section>

<style>
	.step {
		padding: 1.75rem 0;
		border-top: 1px solid var(--color-line);
	}

	@media (min-width: 640px) {
		.step {
			padding: 1.75rem 1.5rem 0 0;
		}
	}

	.step-n {
		display: block;
		font-size: clamp(2.75rem, 2rem + 2.5vw, 4rem);
		line-height: 1;
		font-weight: 300;
		letter-spacing: -0.04em;
		color: var(--color-ink-3);
	}

	.step:last-child .step-n {
		color: var(--color-signal);
	}
</style>
