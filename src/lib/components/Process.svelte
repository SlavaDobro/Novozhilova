<script lang="ts">
	const steps = [
		{ title: 'Знакомство', text: 'Созваниваемся, вы рассказываете, какая у вас 1С и какие отчёты нужны. Если что-то уже не сходится, покажите где.' },
		{ title: 'Разбор справочников', text: 'Смотрю номенклатуру и статьи, ищу дубли и ошибки. Новый список статей согласую с вами.' },
		{ title: 'Настройка отчётов', text: 'Настраиваю ДДС, ОПиУ и баланс и нужные вам варианты этих отчётов.' },
		{ title: 'Сверка и передача', text: 'Сверяем остатки с банком. Показываю, как формировать отчёты, чтобы дальше вы делали это сами.' }
	];

	const needed = [
		'Доступ к базе 1С',
		'Банковские выписки за период сверки',
		'Человек, который знает, как сейчас вносятся платежи',
		'Отчёты, которые вы уже смотрите, если они есть'
	];
</script>

<section id="process" class="process">
	<div class="wrap">
		<p class="rubric">Как идёт работа</p>
		<h2 class="headline">Четыре шага от&nbsp;первого звонка до&nbsp;готовых отчётов</h2>

		<ol class="steps">
			{#each steps as s, i (s.title)}
				<li>
					<span class="n serif" aria-hidden="true">{i + 1}</span>
					<h3>{s.title}</h3>
					<p>{s.text}</p>
				</li>
			{/each}
		</ol>

		<div class="needed">
			<h3 class="needed-title serif">Что понадобится от&nbsp;вас</h3>
			<ul>
				{#each needed as line (line)}
					<li>{line}</li>
				{/each}
			</ul>
		</div>
	</div>
</section>

<style>
	.process {
		padding-block: var(--space-section);
	}

	.headline {
		max-width: 18ch;
	}

	.steps {
		list-style: none;
		padding: 0;
		margin: clamp(3rem, 6vw, 4.5rem) 0 0;
		display: grid;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		gap: 2.5rem clamp(1.25rem, 3vw, 2.75rem);
	}

	.n {
		display: block;
		font-size: clamp(3.5rem, 2rem + 3.5vw, 5.5rem);
		line-height: 1;
		color: var(--color-red);
	}

	.steps h3 {
		margin-top: 1.25rem;
		font-size: 1.25rem;
		font-weight: 600;
		line-height: 1.25;
	}

	.steps p {
		margin-top: 0.5rem;
		color: var(--color-ink-2);
	}

	.steps li {
		border-top: 1.5px solid var(--color-ink);
		padding-top: 1rem;
	}

	/* полоса внизу разворота: список того, что подготовить до первого звонка */
	.needed {
		display: grid;
		grid-template-columns: minmax(0, 3fr) minmax(0, 9fr);
		gap: 1rem clamp(1.25rem, 3vw, 2.75rem);
		align-items: start;
		margin-top: clamp(3rem, 6vw, 4.5rem);
		padding: clamp(1.5rem, 3vw, 2.25rem);
		/* тёмная плашка: следующий разворот кирпичный, так полоса не сливается с ним */
		background: var(--color-ink);
		color: #fff;
	}

	.needed-title {
		font-size: clamp(1.5rem, 1.1rem + 1vw, 2rem);
		font-weight: 400;
		line-height: 1.1;
	}

	.needed ul {
		list-style: none;
		padding: 0;
		margin: 0;
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 0.75rem 2rem;
	}

	.needed li {
		position: relative;
		padding-left: 1.4rem;
	}

	.needed li::before {
		content: '';
		position: absolute;
		left: 0;
		top: 0.55em;
		width: 0.55rem;
		height: 0.55rem;
		background: var(--color-red);
	}

	@media (max-width: 1023px) {
		.steps {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
		.needed {
			grid-template-columns: minmax(0, 1fr);
		}
	}

	@media (max-width: 599px) {
		.steps {
			grid-template-columns: minmax(0, 1fr);
			gap: 2rem;
		}
		.needed ul {
			grid-template-columns: minmax(0, 1fr);
		}
		.steps li {
			display: grid;
			grid-template-columns: 3.25rem minmax(0, 1fr);
			column-gap: 1rem;
		}
		.n {
			grid-row: span 2;
			font-size: 3rem;
		}
		.steps h3 {
			margin-top: 0.4rem;
		}
	}
</style>
