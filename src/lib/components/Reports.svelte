<script lang="ts">
	const reports = [
		{
			abbr: 'ДДС',
			name: 'Движение денег',
			text: 'Показывает, откуда пришли деньги и на что ушли — в разрезе контрагентов, статей, счетов и месяцев, а также по направлениям и видам деятельности. Если в следующем месяце денег не хватит на зарплату и налоги, это будет видно заранее. Вы увидите, сколько денег приносит ваша основная деятельность и за счёт чего гарантируется денежный поток.',
			check: 'Остаток на конец месяца совпадает с выпиской банка.'
		},
		{
			abbr: 'ОПиУ',
			name: 'Прибыли и убытки',
			text: 'Отчёт показывает структуру прибыли по пяти уровням её формирования с расчётом рентабельности по каждому блоку:',
			list: [
				'маржинальная прибыль — после вычета производственной себестоимости;',
				'валовая прибыль по направлениям — после вычета постоянных расходов направлений;',
				'валовая прибыль после общепроизводственных расходов;',
				'операционная прибыль — после вычета административных и коммерческих расходов;',
				'чистая прибыль — с учётом прочих доходов и расходов и налогов.'
			],
			check: 'Выручка, себестоимость и расходы разнесены по статьям, которые вы утвердили.'
		},
		{
			abbr: 'Баланс',
			name: 'Управленческий баланс',
			text: 'Показывает, что есть у компании и сколько она должна: деньги, товар на складе, долги покупателей, долги поставщикам и банку.',
			check: 'Актив и пассив равны до рубля.'
		}
	];

	// содержание номера: разделы сайта как полосы журнала, по порядку
	const toc = [
		{ href: '#systems', title: 'Конфигурации 1С' },
		{ href: '#directories', title: 'Справочники и «Прочее»' },
		{ href: '#versions', title: 'Один отчёт, три версии' },
		{ href: '#brief', title: 'ТЗ для программиста' },
		{ href: '#process', title: 'Четыре шага работы' },
		{ href: '#about', title: 'Интервью с Мариной' },
		{ href: '#contact', title: 'Как связаться' }
	];
</script>

<section id="reports" class="reports">
	<div class="wrap">
		<div class="top">
		<div class="head">
			<p class="rubric">Отчёты</p>
			<h2 class="headline">Три отчёта, по&nbsp;которым видно бизнес</h2>
			<p class="lead">
				Данные для них уже есть в&nbsp;вашей 1С: документы, платежи, остатки. Я&nbsp;настраиваю отчёты в&nbsp;1С так, чтобы
				они отражали ключевые процессы вашего бизнеса и&nbsp;показывали контрольные точки, требующие внимания.
			</p>
		</div>

		<nav class="toc" aria-labelledby="toc-title">
			<p id="toc-title" class="toc-title serif">В&nbsp;этом номере</p>
			<ol>
				{#each toc as t, i (t.href)}
					<li>
						<a href={t.href}>
							<span class="t">{t.title}</span>
							<span class="dots" aria-hidden="true"></span>
							<span class="pg num">{String(i + 3).padStart(2, '0')}</span>
						</a>
					</li>
				{/each}
			</ol>
		</nav>
		</div>

		<div class="cols">
			{#each reports as r, i (r.abbr)}
				<article class="col">
					<p class="abbr serif">{r.abbr}</p>
					<svg class="fig" viewBox="0 0 200 84" aria-hidden="true">
						{#if i === 0}
							{#each [44, 30, 56, 12, 48, 60, 68] as h, j}
								<rect x={j * 29} y={80 - h} width="22" height={h} rx="1.5" fill={j === 3 ? 'var(--color-red)' : 'var(--color-ink)'} />
							{/each}
						{:else if i === 1}
							<rect x="0" y="4" width="22" height="76" rx="1.5" fill="var(--color-ink)" />
							<rect x="29" y="4" width="22" height="34" rx="1.5" fill="#c9c3bd" />
							<rect x="58" y="38" width="22" height="17" rx="1.5" fill="#c9c3bd" />
							<rect x="87" y="55" width="22" height="5" rx="1.5" fill="#c9c3bd" />
							<rect x="116" y="60" width="22" height="4" rx="1.5" fill="#c9c3bd" />
							<rect x="145" y="64" width="22" height="4" rx="1.5" fill="#c9c3bd" />
							<rect x="174" y="68" width="22" height="12" rx="1.5" fill="var(--color-red)" />
						{:else}
							<rect x="20" y="6" width="70" height="20" rx="1.5" fill="var(--color-ink)" />
							<rect x="20" y="28" width="70" height="26" rx="1.5" fill="#3b4256" />
							<rect x="20" y="56" width="70" height="24" rx="1.5" fill="#6b7183" />
							<rect x="110" y="6" width="70" height="38" rx="1.5" fill="#c9c3bd" />
							<rect x="110" y="46" width="70" height="34" rx="1.5" fill="#dcd6d0" />
							<line x1="6" x2="194" y1="3" y2="3" stroke="var(--color-red)" stroke-width="1.5" stroke-dasharray="4 3" />
						{/if}
						<line x1="0" x2="200" y1="80.5" y2="80.5" stroke="var(--color-ink)" stroke-opacity=".25" />
					</svg>
					<h3 class="name">{r.name}</h3>
					<p class="text">{r.text}</p>
					{#if r.list}
						<ul class="levels">
							{#each r.list as item (item)}
								<li>{item}</li>
							{/each}
						</ul>
					{/if}
					<p class="check">{r.check}</p>
				</article>
			{/each}
		</div>
	</div>
</section>

<style>
	.reports {
		padding-block: var(--space-section);
	}

	.top {
		display: grid;
		grid-template-columns: minmax(0, 1fr) minmax(17rem, 24rem);
		gap: 2.5rem clamp(2.5rem, 6vw, 6rem);
		align-items: end;
	}

	.head {
		max-width: 52rem;
	}

	/* содержание номера с отточием до номера полосы */
	.toc {
		border-top: 4px solid var(--color-ink);
		padding-top: 0.85rem;
	}

	.toc-title {
		font-size: 1.375rem;
		line-height: 1.15;
	}

	.toc ol {
		list-style: none;
		padding: 0;
		margin: 0.6rem 0 0;
	}

	.toc a {
		display: flex;
		align-items: baseline;
		gap: 0.5rem;
		padding-block: 0.4rem;
		text-decoration: none;
		color: var(--color-ink);
		font-size: 0.9375rem;
	}

	.toc .dots {
		flex: 1;
		min-width: 1rem;
		border-bottom: 1.5px dotted var(--color-ink-2);
		translate: 0 -0.25em;
	}

	.toc .pg {
		font-weight: 600;
		color: var(--color-red-deep);
	}

	@media (hover: hover) {
		.toc a:hover .t {
			text-decoration: underline;
			text-decoration-color: var(--color-red);
			text-underline-offset: 0.2em;
		}
	}

	@media (max-width: 899px) {
		.top {
			grid-template-columns: minmax(0, 1fr);
		}
		.toc {
			max-width: 26rem;
		}
		/* пункты содержания под палец: 44px по высоте */
		.toc a {
			padding-block: 0.65rem;
		}
	}

	.lead {
		margin-top: 1.5rem;
	}

	.cols {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 0 clamp(1.5rem, 3.5vw, 3.5rem);
		margin-top: clamp(3rem, 6vw, 5rem);
	}

	.col {
		border-top: 1.5px solid var(--color-ink);
		padding-top: 1.25rem;
		display: flex;
		flex-direction: column;
	}

	.abbr {
		font-size: clamp(4rem, 2rem + 5.4vw, 7.5rem);
		line-height: 0.95;
		letter-spacing: -0.02em;
	}

	.fig {
		display: block;
		width: 100%;
		max-width: 15rem;
		height: auto;
		margin-top: 1.75rem;
	}

	.name {
		margin-top: 1.75rem;
		font-size: 1.3125rem;
		font-weight: 600;
		line-height: 1.25;
	}

	.text {
		margin-top: 0.6rem;
		color: var(--color-ink-2);
		max-width: 34ch;
	}

	/* пять уровней прибыли: короткие строки с красной чертой, как в справочнике */
	.levels {
		list-style: none;
		padding: 0;
		margin: 0.75rem 0 0;
		max-width: 36ch;
		color: var(--color-ink-2);
		font-size: 0.9375rem;
		line-height: 1.45;
	}

	.levels li {
		position: relative;
		padding-inline-start: 1.1rem;
	}

	.levels li + li {
		margin-top: 0.45rem;
	}

	.levels li::before {
		content: '';
		position: absolute;
		inset-inline-start: 0;
		top: 0.7em;
		width: 0.55rem;
		height: 2px;
		background: var(--color-red);
	}

	.check {
		margin-top: auto;
		padding-top: 1.25rem;
		font-size: 0.9375rem;
		font-weight: 500;
		max-width: 34ch;
	}

	.check::before {
		content: '';
		display: block;
		width: 2rem;
		height: 2px;
		margin-bottom: 0.75rem;
		background: var(--color-red);
	}

	@media (max-width: 899px) {
		.cols {
			grid-template-columns: minmax(0, 1fr);
			gap: 3rem;
		}
	}
</style>
