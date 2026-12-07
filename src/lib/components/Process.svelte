<script lang="ts">
	const steps = [
		{ title: 'Знакомство', text: 'Созваниваемся. Вы рассказываете, какая у вас 1С, какие отчёты нужны и что сейчас не сходится.' },
		{ title: 'Разбор справочников', text: 'Нахожу дубли, «Прочее» и ошибки в статьях. Предлагаю структуру и согласую её с вами.' },
		{ title: 'Настройка отчётов', text: 'Настраиваю ДДС, ОПиУ и баланс, а для каждого, кто будет их смотреть, свою версию.' },
		{ title: 'Сверка и передача', text: 'Сверяем цифры с банком и вашими данными. Показываю, как формировать отчёты самостоятельно.' }
	];
</script>

<section id="process" class="process">
	<div class="wrap">
		<p class="rubric">Как идёт работа</p>
		<h2 class="headline">От&nbsp;первого созвона до&nbsp;отчёта, которому верят</h2>

		<ol class="steps">
			{#each steps as s, i (s.title)}
				<li>
					<span class="n serif" aria-hidden="true">{i + 1}</span>
					<h3>{s.title}</h3>
					<p>{s.text}</p>
				</li>
			{/each}
		</ol>
	</div>
</section>

<style>
	.process {
		padding-block: clamp(5rem, 10vw, 9rem);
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
		counter-reset: step;
	}

	li {
		border-top: 1.5px solid var(--color-ink);
		padding-top: 1rem;
	}

	.n {
		display: block;
		font-size: clamp(3.5rem, 2rem + 3.5vw, 5.5rem);
		line-height: 1;
		color: var(--color-red);
	}

	h3 {
		margin-top: 1.25rem;
		font-size: 1.25rem;
		font-weight: 600;
		line-height: 1.25;
	}

	p {
		margin-top: 0.5rem;
		color: var(--color-ink-2);
	}

	@media (max-width: 1023px) {
		.steps {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
	}

	@media (max-width: 599px) {
		.steps {
			grid-template-columns: minmax(0, 1fr);
			gap: 2rem;
		}
		li {
			display: grid;
			grid-template-columns: 3.25rem minmax(0, 1fr);
			column-gap: 1rem;
		}
		.n {
			grid-row: span 2;
			font-size: 3rem;
		}
		h3 {
			margin-top: 0.4rem;
		}
	}
</style>
