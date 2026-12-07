<script lang="ts">
	import { asset } from '$app/paths';
	import { facts } from '#lib/site.js';

	const qa = [
		{
			q: 'С чего вы начинаете работу?',
			a: 'Со справочников. Пока номенклатура и статьи заведены как попало, отчёт настроить можно, но пользоваться им не получится.'
		},
		{
			q: 'Нужно ли менять или обновлять 1С?',
			a: 'Обычно нет. Я работаю в той программе и на том релизе, которые у вас стоят. Если для задачи понадобится доработка или обновление, скажу заранее.'
		},
		{
			q: 'Почему не собрать отчёты в Excel?',
			a: 'Собрать можно, но тогда каждый месяц придётся заново выгружать данные и проверять формулы. Отчёт, настроенный в 1С, формируется за пару минут на текущих данных.'
		},
		{
			q: 'Вы работаете с отраслевыми конфигурациями?',
			a: 'Да. Отраслевые решения сделаны на основе типовых, но в каждом есть свои документы и настройки. Перед работой я разбираюсь, как устроена ваша.'
		},
		{
			q: 'Сколько стоит настройка?',
			a: 'Зависит от конфигурации, от того, в каком состоянии справочники, и от того, какие отчёты нужны. Опишите задачу, я посмотрю базу и назову стоимость и сроки.'
		}
	];

	const hasFacts = facts.experience || facts.certificates.length;
</script>

<section id="about" class="about on-brick">
	<div class="wrap grid">
		<div class="intro">
			<p class="rubric">Интервью</p>
			<h2 class="headline">Пять вопросов Марине</h2>
			<p class="lead">
				Марина Новожилова настраивает управленческий учёт в&nbsp;1С. Здесь ответы на&nbsp;вопросы, которые ей
				обычно задают перед началом работы.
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

			<figure class="portrait">
				<img
					src={asset('img/marina-chair-720.webp')}
					srcset="{asset('img/marina-chair-720.webp')} 720w, {asset('img/marina-chair-1400.webp')} 1400w"
					sizes="(min-width: 900px) 36vw, 100vw"
					alt="Марина Новожилова в белой рубашке сидит в кресле и улыбается"
					width="1400"
					height="2099"
					loading="lazy"
				/>
			</figure>
		</div>

		<div class="qa">
			{#each qa as item, i (item.q)}
				<div class="pair">
					<h3 class="q serif">{item.q}</h3>
					<p class="a">{item.a}</p>
				</div>
				{#if i === 1}
					<!-- вынос цитаты, как в журнальном интервью: фраза из первого ответа крупно -->
					<figure class="pull">
						<blockquote>
							<p>Пока справочники заведены как попало, отчётом пользоваться не&nbsp;получится.</p>
						</blockquote>
					</figure>
				{/if}
			{/each}
		</div>
	</div>
</section>

<style>
	.about {
		background: var(--color-brick);
		padding-block: var(--space-section);
	}

	.grid {
		display: grid;
		grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
		gap: 3rem clamp(2.5rem, 6vw, 7rem);
		align-items: start;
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

	.portrait {
		margin: 2.5rem 0 0;
		max-width: 30rem;
	}

	.portrait img {
		display: block;
		width: 100%;
		height: auto;
		aspect-ratio: 4 / 5;
		object-fit: cover;
		object-position: 50% 30%;
	}

	.pair {
		padding-block: 1.75rem;
		border-top: 1px solid var(--color-line);
	}

	.pair:first-child {
		border-top: 1.5px solid var(--color-ink);
	}

	.pull {
		margin: 0.75rem 0 2rem;
		padding: 0.25rem 0 0.25rem clamp(1rem, 3vw, 2.5rem);
		border-inline-start: 4px solid var(--color-red);
	}

	.pull p {
		font-family: var(--font-serif);
		font-size: clamp(1.625rem, 1.1rem + 1.6vw, 2.625rem);
		line-height: 1.12;
		color: var(--color-red-deep);
		max-width: 22ch;
		text-wrap: balance;
	}

	.pull p::before {
		content: '«';
	}

	.pull p::after {
		content: '»';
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
		.portrait {
			margin-top: 2rem;
		}
	}
</style>
