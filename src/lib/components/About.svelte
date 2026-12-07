<script lang="ts">
	import { asset } from '$app/paths';
	import { facts } from '#lib/site.js';

	const qa = [
		{
			q: 'С чего вы начинаете работу?',
			a: 'Со справочников. Если номенклатура и статьи заведены как попало, никакая настройка отчётов не поможет: цифры будут, а смысла в них не будет.'
		},
		{
			q: 'Нужно ли менять или обновлять 1С?',
			a: 'Чаще всего нет. Я работаю с той программой и версией, которая у вас уже стоит. Если для задачи действительно нужна доработка, скажу об этом до начала работы.'
		},
		{
			q: 'Почему не собрать отчёты в Excel?',
			a: 'Можно, но каждый месяц заново и с риском ошибиться при выгрузке. Настроенный в 1С отчёт формируется за минуту и всегда на свежих данных.'
		},
		{
			q: 'Вы работаете с отраслевыми конфигурациями?',
			a: 'Да. Отраслевые решения построены на тех же механизмах, что и типовые, но у каждого свои особенности. Их я учитываю при настройке.'
		},
		{
			q: 'Сколько стоит настройка?',
			a: 'Зависит от конфигурации, состояния справочников и того, какие отчёты нужны. Опишите задачу: после разбора базы назову стоимость и сроки.'
		}
	];

	const hasFacts = facts.experience || facts.certificates.length;
</script>

<section id="about" class="about on-brick">
	<figure class="wide">
		<img
			src={asset('img/marina-window-720.webp')}
			srcset="{asset('img/marina-window-720.webp')} 720w, {asset('img/marina-window-1400.webp')} 1400w"
			sizes="100vw"
			alt="Марина Новожилова в красном платье у большого окна"
			width="1400"
			height="933"
			loading="lazy"
		/>
	</figure>

	<div class="wrap grid">
		<div class="intro">
			<p class="rubric">Интервью</p>
			<h2 class="headline">Пять вопросов Марине</h2>
			<p class="lead">
				Марина Новожилова настраивает управленческий учёт в&nbsp;1С для собственников бизнеса и&nbsp;их&nbsp;финансистов.
				Отвечает на&nbsp;то, о&nbsp;чём спрашивают чаще всего до&nbsp;начала работы.
			</p>

			{#if hasFacts}
				<dl class="facts">
					{#if facts.experience}
						<div><dt>Опыт</dt><dd>{facts.experience}</dd></div>
					{/if}
					{#if facts.certificates.length}
						<div><dt>Сертификаты</dt><dd>{facts.certificates.join(', ')}</dd></div>
					{/if}
				</dl>
			{/if}
		</div>

		<div class="qa">
			{#each qa as item (item.q)}
				<div class="pair">
					<h3 class="q serif">{item.q}</h3>
					<p class="a">{item.a}</p>
				</div>
			{/each}
		</div>
	</div>
</section>

<style>
	.about {
		background: var(--color-brick);
		padding-bottom: clamp(5rem, 10vw, 9rem);
	}

	.wide {
		margin: 0;
	}

	.wide img {
		display: block;
		width: 100%;
		height: clamp(20rem, 52vw, 46rem);
		object-fit: cover;
		object-position: 50% 40%;
	}

	.grid {
		display: grid;
		grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
		gap: 3rem clamp(2.5rem, 6vw, 7rem);
		padding-top: clamp(3.5rem, 7vw, 6rem);
		align-items: start;
	}

	.intro {
		position: sticky;
		top: 6rem;
	}

	.lead {
		margin-top: 1.5rem;
	}

	.facts {
		margin: 2rem 0 0;
	}

	.facts div {
		display: flex;
		gap: 1rem;
		padding-block: 0.75rem;
		border-top: 1px solid var(--color-line);
	}

	.facts dt {
		min-width: 7rem;
		color: var(--color-ink-2);
	}

	.facts dd {
		margin: 0;
		font-weight: 500;
	}

	.pair {
		padding-block: 1.75rem;
		border-top: 1px solid var(--color-line);
	}

	.pair:first-child {
		border-top: 1.5px solid var(--color-ink);
	}

	.q {
		font-size: clamp(1.5rem, 1.1rem + 1.1vw, 2.125rem);
		line-height: 1.12;
	}

	.a {
		margin-top: 0.75rem;
		color: var(--color-ink-2);
		max-width: 40rem;
	}

	@media (max-width: 899px) {
		.grid {
			grid-template-columns: minmax(0, 1fr);
		}
		.intro {
			position: static;
		}
		.wide img {
			height: auto;
			aspect-ratio: 4 / 3;
			object-position: 62% 50%;
		}
	}
</style>
