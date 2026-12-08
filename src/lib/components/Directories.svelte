<script lang="ts">
	import { asset } from '$app/paths';
	import { inview } from '#lib/motion.js';

	const items = [
		{ name: 'Номенклатура', text: 'Группы товаров и услуг, по которым можно посчитать маржу каждого направления.' },
		{ name: 'Статьи доходов и расходов', text: 'Каждая операция попадает в свою строку ОПиУ.' },
		{ name: 'Статьи движения денег', text: 'Платёж из банковской выписки сразу получает статью, и в конце месяца ничего не приходится разносить вручную.' }
	];

	// так обычно выглядит справочник статей до наведения порядка
	const dupes = ['Прочие расходы', 'Расходы прочие', 'Хоз. нужды', 'Хознужды'];
</script>

<section id="directories" class="spread">
	<div class="wrap grid">
		<div class="main">
			<p class="rubric">Справочники</p>
			<h2 class="quote serif" use:inview={0.5}>
				Когда половина расходов в&nbsp;статье <span class="strike">«Прочее»</span>, отчёт ничего не&nbsp;говорит
			</h2>
			<div class="body">
				<p>
					Управленческие отчёты в&nbsp;1С строятся на&nbsp;справочниках. Если статьи заводили разные люди в&nbsp;разное
					время, в&nbsp;ДДС появляются дубли, а&nbsp;часть платежей уходит в&nbsp;«Прочее». Сверить такой отчёт с&nbsp;банком
					не&nbsp;получится.
				</p>
				<p>
					Поэтому работу я&nbsp;начинаю со&nbsp;справочников. Смотрю, что уже заведено, объединяю дубли, предлагаю список
					статей и&nbsp;согласую его с&nbsp;вами. Отчёты настраиваю после этого.
				</p>
			</div>

			<dl class="list">
				{#each items as it (it.name)}
					<div>
						<dt>{it.name}</dt>
						<dd>{it.text}</dd>
					</div>
				{/each}
			</dl>
		</div>

		<div class="side">
		<figure class="photo">
			<img
				src={asset('img/marina-red-720.webp')}
				srcset="{asset('img/marina-red-720.webp')} 720w, {asset('img/marina-red-1400.webp')} 1400w"
				sizes="(min-width: 900px) 30vw, 100vw"
				alt="Марина Новожилова в красной блузке у кирпичной стены"
				width="1400"
				height="2099"
				loading="lazy"
			/>
		</figure>

		<div class="example" use:inview={0.6}>
			<p class="ex-title">Пример из справочника статей</p>
			<p class="ex-label">Было четыре статьи</p>
			<ul class="dupes">
				{#each dupes as d, i (d)}
					<li style="--i: {i}"><del>{d}</del></li>
				{/each}
			</ul>
			<p class="ex-label">Стала одна</p>
			<p class="result serif">Хозяйственные расходы</p>
		</div>
		</div>
	</div>
</section>

<style>
	.spread {
		padding-block: var(--space-section);
	}

	.grid {
		display: grid;
		grid-template-columns: minmax(0, 7fr) minmax(0, 4fr);
		gap: clamp(2.5rem, 6vw, 7rem);
		align-items: start;
	}

	.quote {
		margin-top: 1rem;
		font-size: clamp(2.25rem, 1.2rem + 3.9vw, 4.875rem);
		line-height: 1.04;
		letter-spacing: -0.01em;
		max-width: 16ch;
	}

	.strike {
		position: relative;
		white-space: nowrap;
	}

	/* единственный акцент разворота: «Прочее» перечёркивается, когда до него дошли */
	.strike::after {
		content: '';
		position: absolute;
		left: -3%;
		right: -3%;
		top: 54%;
		height: 0.08em;
		background: var(--color-red);
		transform: scaleX(0);
		transform-origin: left center;
		transition: transform 0.9s var(--ease-cover) 0.25s;
	}

	.quote:global(.on) .strike::after {
		transform: scaleX(1);
	}

	.body {
		margin-top: 2.25rem;
		columns: 2;
		column-gap: 2.5rem;
		column-rule: 1px solid var(--color-line);
		max-width: 48rem;
		color: var(--color-ink-2);
	}

	.body p {
		break-inside: avoid;
	}

	/* буквица, как в начале журнальной статьи */
	.body p:first-child::first-letter {
		float: inline-start;
		font-family: var(--font-serif);
		font-size: 3.6em;
		line-height: 0.82;
		padding: 0.08em 0.1em 0 0;
		color: var(--color-red);
	}

	.body p + p {
		margin-top: 1em;
	}

	.list {
		margin: 3rem 0 0;
		max-width: 48rem;
	}

	.list div {
		display: grid;
		grid-template-columns: minmax(0, 15rem) minmax(0, 1fr);
		gap: 0.25rem 2rem;
		padding-block: 1rem;
		border-top: 1px solid var(--color-line);
	}

	dt {
		font-weight: 600;
	}

	dd {
		margin: 0;
		color: var(--color-ink-2);
	}

	.photo {
		margin: 0;
	}

	.photo img {
		display: block;
		width: 100%;
		height: auto;
	}

	/* карточка лежит на краю фото, как вклейка */
	.example {
		position: relative;
		margin: -3.5rem 0 0 -2rem;
		width: calc(100% + 1rem);
		max-width: 22rem;
		padding: 1.25rem 1.4rem 1.4rem;
		background: var(--color-brick);
	}

	.ex-title {
		font-weight: 600;
	}

	.ex-label {
		margin-top: 0.9rem;
		font-size: 0.8125rem;
		color: var(--color-ink-2);
	}

	.dupes {
		list-style: none;
		padding: 0;
		margin: 0.35rem 0 0;
	}

	.dupes li {
		padding-block: 0.3rem;
		border-bottom: 1px solid var(--color-line);
	}

	.dupes del {
		position: relative;
		text-decoration: line-through var(--color-red) 2px;
	}

	.result {
		margin-top: 0.35rem;
		font-size: 1.375rem;
		line-height: 1.15;
		color: var(--color-red-deep);
	}

	/* дубли зачёркиваются по очереди, когда карточка в кадре; без анимации линия просто есть */
	@media (prefers-reduced-motion: no-preference) {
		.dupes del {
			text-decoration: none;
		}
		.dupes del::after {
			content: '';
			position: absolute;
			left: -2px;
			right: -2px;
			top: 55%;
			height: 2px;
			background: var(--color-red);
			transform: scaleX(0);
			transform-origin: left center;
			transition: transform 0.45s var(--ease-out-soft);
			transition-delay: calc(0.2s + var(--i) * 0.15s);
		}
		.example:global(.on) .dupes del::after {
			transform: none;
		}
	}

	@media (forced-colors: active) {
		.dupes del {
			text-decoration: line-through;
		}
		.dupes del::after {
			display: none;
		}
	}

	@media (max-width: 899px) {
		.grid {
			grid-template-columns: minmax(0, 1fr);
		}
		.side {
			max-width: 28rem;
		}
		/* на телефоне кадр короче: лицо и красная блузка, без лишней высоты */
		.photo img {
			aspect-ratio: 4 / 4.6;
			object-fit: cover;
			object-position: 50% 18%;
		}
		.example {
			margin: -3rem 0 0 1rem;
			width: auto;
		}
		.body {
			columns: 1;
		}
		.list div {
			grid-template-columns: minmax(0, 1fr);
		}
	}
</style>
