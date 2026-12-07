<script lang="ts">
	import { asset } from '$app/paths';
	import { inview } from '#lib/motion.js';

	const items = [
		{ name: 'Номенклатура', text: 'Группы и виды товаров и услуг такие, чтобы была видна маржа по каждому направлению.' },
		{ name: 'Статьи доходов и расходов', text: 'Каждая операция попадает в понятную строку ОПиУ, а «Прочее» остаётся пустым.' },
		{ name: 'Статьи движения денег', text: 'Платёж из банка сразу ложится в нужную строку ДДС, без ручной разноски в конце месяца.' }
	];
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
					Любой управленческий отчёт собирается из&nbsp;справочников. Если их&nbsp;завели наспех, ДДС не&nbsp;сойдётся
					с&nbsp;банком, а&nbsp;прибыль в&nbsp;ОПиУ будет жить своей жизнью.
				</p>
				<p>
					Поэтому я&nbsp;начинаю с&nbsp;них: разбираю, что уже есть, убираю дубли и&nbsp;раскладываю статьи так, чтобы
					собственник узнавал в&nbsp;отчёте свой бизнес. Только потом настраиваю сами отчёты.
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

		<figure class="side">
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
	</div>
</section>

<style>
	.spread {
		padding-block: clamp(5rem, 11vw, 10rem);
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
		max-width: 48rem;
		color: var(--color-ink-2);
	}

	.body p {
		break-inside: avoid;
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

	.side {
		margin: 0;
		position: sticky;
		top: 6rem;
	}

	.side img {
		display: block;
		width: 100%;
		height: auto;
	}

	@media (max-width: 899px) {
		.grid {
			grid-template-columns: minmax(0, 1fr);
		}
		.side {
			position: static;
			max-width: 28rem;
		}
		.body {
			columns: 1;
		}
		.list div {
			grid-template-columns: minmax(0, 1fr);
		}
	}
</style>
