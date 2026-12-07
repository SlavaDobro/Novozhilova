<script lang="ts">
	const reports = [
		{
			abbr: 'ДДС',
			name: 'Движение денег',
			text: 'Откуда пришли деньги и куда ушли: по статьям, счетам и месяцам. Кассовый разрыв в этом отчёте видно заранее, а не в день зарплаты.',
			check: 'Остаток на конец месяца совпадает с выпиской банка.'
		},
		{
			abbr: 'ОПиУ',
			name: 'Прибыли и убытки',
			text: 'Сколько бизнес заработал на самом деле. Деньги на счёте и прибыль — разные вещи, и этот отчёт показывает разницу.',
			check: 'Выручка, себестоимость и расходы разложены по понятным статьям.'
		},
		{
			abbr: 'Баланс',
			name: 'Управленческий баланс',
			text: 'Чем владеет компания и кому должна: деньги, запасы, долги покупателей и поставщикам, кредиты.',
			check: 'Актив равен пассиву до рубля.'
		}
	];
</script>

<section id="reports" class="reports">
	<div class="wrap">
		<div class="head">
			<p class="rubric">Отчёты</p>
			<h2 class="headline">Три отчёта, по&nbsp;которым видно бизнес</h2>
			<p class="lead">
				Все три собираются из&nbsp;данных, которые уже есть в&nbsp;вашей 1С. Я&nbsp;настраиваю их&nbsp;так, чтобы
				цифры совпадали между собой, с&nbsp;банком и&nbsp;со&nbsp;здравым смыслом.
			</p>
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
					<p class="check">{r.check}</p>
				</article>
			{/each}
		</div>
	</div>
</section>

<style>
	.reports {
		padding-block: clamp(5rem, 10vw, 9rem);
	}

	.head {
		max-width: 52rem;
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
