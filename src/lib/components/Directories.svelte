<script lang="ts">
	import { slide } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { ms } from '#lib/motion.js';

	type Node = { label: string; children?: string[] };
	type Dir = { title: string; text: string; tree: Node[] };

	const dirs: Dir[] = [
		{
			title: 'Номенклатура',
			text: 'Группы товаров и услуг. От них зависит, в каких разрезах потом считаются выручка и маржа.',
			tree: [
				{ label: 'Товары', children: ['Готовая продукция', 'Товары для перепродажи'] },
				{ label: 'Материалы', children: ['Сырьё', 'Упаковка'] },
				{ label: 'Услуги', children: ['Доставка', 'Монтаж'] }
			]
		},
		{
			title: 'Статьи доходов и расходов',
			text: 'На них стоит отчёт о прибылях и убытках. Каждая трата получает свою статью с понятным названием.',
			tree: [
				{ label: 'Коммерческие расходы', children: ['Реклама', 'Доставка покупателям'] },
				{ label: 'Управленческие расходы', children: ['Оплата труда', 'Аренда офиса'] },
				{ label: 'Прочие доходы', children: ['Курсовые разницы'] }
			]
		},
		{
			title: 'Статьи движения денег',
			text: 'На них стоит ДДС. Поступления, выплаты и перемещения между своими счетами разведены по разным группам.',
			tree: [
				{ label: 'Поступления', children: ['От покупателей', 'Займы полученные'] },
				{ label: 'Выплаты', children: ['Поставщикам', 'Налоги и взносы'] },
				{ label: 'Перемещения', children: ['Между счетами'] }
			]
		}
	];

	let openMap = $state<Record<string, boolean>>(
		Object.fromEntries(dirs.map((d) => [`${d.title}/${d.tree[0].label}`, true]))
	);
</script>

<section id="directories" class="bg-porcelain py-24 lg:py-36">
	<div class="wrap">
		<div class="grid gap-6 lg:grid-cols-12 lg:items-end">
			<h2 class="display lg:col-span-7">Сначала порядок в&nbsp;справочниках</h2>
			<p class="lead lg:col-span-5 lg:pb-2">
				Если половина расходов лежит в&nbsp;статье «Прочие», отчёт о&nbsp;прибылях и&nbsp;убытках ничего не&nbsp;объяснит.
				Поэтому до&nbsp;настройки отчётов я&nbsp;перебираю справочники.
			</p>
		</div>

		<div class="mt-14 grid gap-5 md:grid-cols-3 lg:mt-20 lg:gap-8">
			{#each dirs as d}
				<article class="card">
					<h3 class="serif text-[1.7rem] leading-[1.05] font-medium">{d.title}</h3>
					<p class="mt-3 text-[0.95rem] text-ink-2">{d.text}</p>

					<ul class="tree-list" aria-label="Пример справочника «{d.title}»">
						{#each d.tree as node}
							{@const key = `${d.title}/${node.label}`}
							<li>
								<button type="button" class="node" aria-expanded={!!openMap[key]} onclick={() => (openMap[key] = !openMap[key])}>
									<span class="box" aria-hidden="true">{openMap[key] ? '−' : '+'}</span>
									<span class="folder" aria-hidden="true"></span>
									{node.label}
								</button>
								{#if openMap[key] && node.children}
									<ul class="kids" transition:slide={{ duration: ms(240), easing: cubicOut }}>
										{#each node.children as c}
											<li class="leaf">{c}</li>
										{/each}
									</ul>
								{/if}
							</li>
						{/each}
					</ul>
				</article>
			{/each}
		</div>
	</div>
</section>

<style>
	.card {
		display: flex;
		flex-direction: column;
		padding: 1.75rem 1.5rem 1.25rem;
		border-radius: 4px;
		background: var(--color-sheet);
		box-shadow: 0 24px 60px -44px rgb(13 20 36 / 0.5);
	}

	@media (min-width: 1024px) {
		.card {
			padding: 2.25rem 2rem 1.5rem;
		}
	}

	.tree-list {
		margin-top: 1.75rem;
		padding-top: 0.75rem;
		border-top: 1px solid var(--color-line-2);
	}

	.node {
		display: flex;
		align-items: center;
		gap: 0.6rem;
		width: 100%;
		min-height: 2.6rem;
		padding: 0 0.4rem;
		border-radius: 3px;
		text-align: left;
		font-weight: 450;
		font-size: 0.95rem;
		transition: background-color 150ms ease-out;
	}

	@media (hover: hover) {
		.node:hover {
			background: var(--color-group-2);
		}
	}

	.box {
		display: inline-grid;
		place-items: center;
		width: 1rem;
		height: 1rem;
		flex-shrink: 0;
		border: 1px solid #cdbf9f;
		border-radius: 2px;
		font-size: 0.72rem;
		line-height: 1;
		color: var(--color-ink-2);
	}

	.folder {
		position: relative;
		width: 1.05rem;
		height: 0.78rem;
		flex-shrink: 0;
		border-radius: 1px 2px 2px 2px;
		background: #dcc488;
	}

	.folder::before {
		content: '';
		position: absolute;
		left: 0;
		top: -3px;
		width: 45%;
		height: 4px;
		border-radius: 2px 2px 0 0;
		background: #cfb26a;
	}

	.kids {
		margin-left: 0.9rem;
		padding-left: 1.4rem;
		border-left: 1px solid var(--color-line);
	}

	.leaf {
		position: relative;
		display: flex;
		align-items: center;
		min-height: 2.2rem;
		font-size: 0.92rem;
		color: var(--color-ink-2);
	}

	.leaf::before {
		content: '';
		position: absolute;
		left: -1.4rem;
		width: 0.9rem;
		height: 1px;
		background: var(--color-line);
	}
</style>
