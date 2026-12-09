<script lang="ts">
	import { inview } from '#lib/motion.js';

	// маршрут: у каждой остановки то, что клиент получает на выходе
	const steps = [
		{
			title: 'Знакомство',
			text: 'Созваниваемся, вы рассказываете, какая у вас 1С и какие отчёты нужны. Если что-то уже не сходится, покажите где.',
			result: 'Понятно, что настраиваем и сколько это стоит'
		},
		{
			title: 'Разбор справочников',
			text: 'Смотрю номенклатуру и статьи, ищу дубли и ошибки. Новый список статей согласую с вами.',
			result: 'Список статей, который вы утвердили'
		},
		{
			title: 'Настройка отчётов',
			text: 'Настраиваю ДДС, ОПиУ и баланс и нужные вам варианты этих отчётов.',
			result: 'Отчёты и их версии в вашей базе'
		},
		{
			title: 'Сверка и передача',
			text: 'Сверяем остатки с банком и вашими отчётами в Excel (если они есть). Показываю, как формировать отчёты, чтобы дальше вы делали это сами.',
			result: 'Остаток в ДДС совпадает с выпиской'
		}
	];

	const needed = [
		'Доступ к базе 1С',
		'Человек, который знает, как сейчас вносятся операции в 1С',
		'Отчёты, которые вы уже смотрите, если они есть'
	];
</script>

<section id="process" class="process">
	<div class="wrap">
		<p class="rubric">Как идёт работа</p>
		<h2 class="headline">Четыре шага от&nbsp;первого звонка до&nbsp;готовых отчётов</h2>

		<!-- маршрут: одна линия через все этапы, на остановках то, что вы получаете -->
		<ol class="route" use:inview={0.3}>
			{#each steps as s, i (s.title)}
				<li class="stop" class:last={i === steps.length - 1} style="--i: {i}">
					<span class="node" aria-hidden="true"></span>
					<h3>{s.title}</h3>
					<p class="text">{s.text}</p>
					<p class="result"><span class="result-label">На выходе</span>{s.result}</p>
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

	.route {
		position: relative;
		list-style: none;
		padding: 0;
		margin: clamp(3rem, 6vw, 4.5rem) 0 0;
		--gap: clamp(1.25rem, 3vw, 2.75rem);
		display: grid;
		grid-template-columns: repeat(4, minmax(0, 1fr));
		gap: 0 var(--gap);
	}

	/* строки подсетки: остановка, заголовок, текст, итог стоят на одной высоте во всех колонках */
	.stop {
		position: relative;
		display: grid;
		grid-row: span 4;
		grid-template-rows: subgrid;
		align-content: start;
	}

	/* отрезок линии от этой остановки до следующей; у финиша его нет */
	.stop:not(.last)::before {
		content: '';
		position: absolute;
		top: 0.6875rem;
		left: 0.6875rem;
		width: calc(100% + var(--gap));
		height: 3px;
		margin-top: -1.5px;
		background: var(--color-ink);
		transform-origin: left center;
	}

	/* остановка: кольцо на линии; финиш закрашен красным */
	.node {
		position: relative;
		z-index: 1;
		width: 1.375rem;
		height: 1.375rem;
		border: 3px solid var(--color-ink);
		border-radius: 50%;
		background: #fff;
	}

	.last .node {
		border-color: var(--color-red);
		background: var(--color-red);
		box-shadow: inset 0 0 0 3px #fff;
	}

	.stop h3 {
		margin-top: 1.25rem;
		font-family: var(--font-serif);
		font-size: clamp(1.5rem, 1.15rem + 0.8vw, 1.875rem);
		font-weight: 400;
		line-height: 1.1;
	}

	.text {
		margin-top: 0.6rem;
		color: var(--color-ink-2);
	}

	/* итог этапа прижат к низу, чтобы итоги стояли на одной линии */
	.result {
		padding-top: 1.25rem;
		font-weight: 600;
		line-height: 1.35;
	}

	.result-label {
		display: block;
		margin-bottom: 0.3rem;
		padding-top: 0.75rem;
		border-top: 1px dashed var(--color-ink-2);
		font-size: 0.8125rem;
		font-weight: 500;
		color: var(--color-red-deep);
	}

	/* линия прорисовывается слева направо, остановки загораются по очереди */
	@media (prefers-reduced-motion: no-preference) {
		.stop::before {
			transform: scaleX(0);
			transition: transform 0.5s var(--ease-out-soft);
			transition-delay: calc(var(--i) * 0.25s + 0.2s);
		}
		.node {
			scale: 0.4;
			opacity: 0;
			transition:
				scale 0.35s var(--ease-out-soft),
				opacity 0.35s var(--ease-out-soft);
			transition-delay: calc(var(--i) * 0.25s + 0.1s);
		}
		.route:global(.on) .stop::before {
			transform: none;
		}
		.route:global(.on) .node {
			scale: 1;
			opacity: 1;
		}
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

	/* уже 1024px маршрут становится вертикальным: линия слева, остановки сверху вниз */
	@media (max-width: 1023px) {
		.route {
			grid-template-columns: minmax(0, 1fr);
			padding-inline-start: 2.5rem;
		}
		.stop {
			display: block;
			grid-row: auto;
			padding-bottom: 2.25rem;
		}
		.stop:not(.last)::before {
			top: 1rem;
			left: -1.9375rem;
			width: 3px;
			height: 100%;
			margin-top: 0;
			transform-origin: center top;
		}
		.node {
			position: absolute;
			left: -2.5rem;
			top: 0.35rem;
		}
		.stop h3 {
			margin-top: 0;
		}
		.result {
			margin-top: 0;
			max-width: 34rem;
		}
		.text {
			max-width: 40rem;
		}
		.needed {
			grid-template-columns: minmax(0, 1fr);
		}
	}

	@media (max-width: 1023px) and (prefers-reduced-motion: no-preference) {
		.stop::before {
			transform: scaleY(0);
		}
	}

	@media (max-width: 599px) {
		.needed ul {
			grid-template-columns: minmax(0, 1fr);
		}
	}
</style>
