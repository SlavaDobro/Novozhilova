<script lang="ts">
	import { slide } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { ms } from '#lib/motion.js';

	type Node = { label: string; children?: string[] };
	type Dir = { title: string; text: string; tree: Node[] };

	const dirs: Dir[] = [
		{
			title: 'Номенклатура',
			text: 'Группы товаров и услуг, по которым потом считаются выручка, себестоимость и маржа.',
			tree: [
				{ label: 'Товары', children: ['Готовая продукция', 'Товары для перепродажи'] },
				{ label: 'Материалы', children: ['Сырьё', 'Упаковка'] },
				{ label: 'Услуги', children: ['Доставка', 'Монтаж'] }
			]
		},
		{
			title: 'Статьи доходов и расходов',
			text: 'Основа отчёта о прибылях и убытках: каждая трата попадает в понятную статью, а не в «прочие».',
			tree: [
				{ label: 'Коммерческие расходы', children: ['Реклама', 'Доставка покупателям'] },
				{ label: 'Управленческие расходы', children: ['Оплата труда', 'Аренда офиса'] },
				{ label: 'Прочие доходы', children: ['Курсовые разницы'] }
			]
		},
		{
			title: 'Статьи движения денег',
			text: 'Основа отчёта ДДС: поступления и выплаты разложены так, чтобы видеть, куда уходят деньги.',
			tree: [
				{ label: 'Поступления', children: ['От покупателей', 'Займы полученные'] },
				{ label: 'Выплаты', children: ['Поставщикам', 'Налоги и взносы'] },
				{ label: 'Перемещения', children: ['Между счетами'] }
			]
		}
	];

	// какие группы раскрыты: по умолчанию первая в каждом справочнике
	let openMap = $state<Record<string, boolean>>(
		Object.fromEntries(dirs.map((d) => [`${d.title}/${d.tree[0].label}`, true]))
	);

	function toggle(key: string) {
		openMap[key] = !openMap[key];
	}
</script>

<section id="directories" class="bg-sheet py-20 lg:py-32">
	<div class="wrap">
		<div class="grid gap-6 lg:grid-cols-12 lg:items-end">
			<h2 class="h2 lg:col-span-7">Отчёты сходятся, когда в&nbsp;справочниках порядок</h2>
			<p class="lead lg:col-span-5 lg:pb-1">
				Настраиваю справочники под управленческий учёт. Если статьи заведены как попало, никакой
				отчёт не&nbsp;покажет правду. Поэтому начинаю с&nbsp;них.
			</p>
		</div>

		<div class="mt-12 grid gap-4 md:grid-cols-3 lg:mt-16 lg:gap-6">
			{#each dirs as d}
				<article class="flex flex-col rounded-[14px] bg-paper p-5 ring-1 ring-line sm:p-6">
					<h3 class="text-[1.25rem] font-semibold tracking-[-0.015em]">{d.title}</h3>
					<p class="mt-2 text-[0.95rem] text-ink-2">{d.text}</p>

					<ul class="mt-6 rounded-[10px] bg-sheet p-2 ring-1 ring-line-2" aria-label="Пример справочника «{d.title}»">
						{#each d.tree as node}
							{@const key = `${d.title}/${node.label}`}
							<li>
								<button
									type="button"
									class="node"
									aria-expanded={!!openMap[key]}
									onclick={() => toggle(key)}
								>
									<span class="box" aria-hidden="true">{openMap[key] ? '−' : '+'}</span>
									<span class="folder" aria-hidden="true"></span>
									{node.label}
								</button>
								{#if openMap[key] && node.children}
									<ul transition:slide={{ duration: ms(220), easing: cubicOut }}>
										{#each node.children as c}
											<li class="leaf"><span class="dash" aria-hidden="true"></span>{c}</li>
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
	.node {
		display: flex;
		align-items: center;
		gap: 0.55rem;
		width: 100%;
		min-height: 2.5rem;
		padding: 0 0.6rem;
		border-radius: 6px;
		text-align: left;
		font-weight: 500;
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
		border: 1px solid #cdbf9f;
		border-radius: 3px;
		font-size: 0.72rem;
		line-height: 1;
		color: var(--color-ink-2);
		flex-shrink: 0;
	}

	.folder {
		width: 1.05rem;
		height: 0.8rem;
		border-radius: 2px 3px 3px 3px;
		background: #e2c97f;
		position: relative;
		flex-shrink: 0;
	}

	.folder::before {
		content: '';
		position: absolute;
		left: 0;
		top: -3px;
		width: 45%;
		height: 4px;
		border-radius: 2px 2px 0 0;
		background: #d6b863;
	}

	.leaf {
		display: flex;
		align-items: center;
		gap: 0.6rem;
		min-height: 2.25rem;
		padding-left: 2.25rem;
		font-size: 0.92rem;
		color: var(--color-ink-2);
	}

	.dash {
		width: 0.7rem;
		height: 1px;
		background: var(--color-line);
	}
</style>
