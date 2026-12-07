<script lang="ts">
	const inside = [
		'Что должно получиться, с примером готового отчёта',
		'Из каких данных и по каким правилам считать',
		'Как проверить результат на ваших цифрах'
	];

	// так выглядит работа с программистом: вопросы приходят Марине, а не владельцу бизнеса
	const chat = [
		{ from: 'Программист', me: false, text: 'Направление брать из номенклатуры или из договора?' },
		{
			from: 'Марина',
			me: true,
			text: 'Из карточки номенклатуры, как в пункте 2. Если поле пустое, показываем такие продажи отдельной строкой «Без направления».'
		}
	];
</script>

<section id="brief" class="brief on-red">
	<div class="wrap grid">
		<div class="main">
			<p class="rubric">Доработки</p>
			<h2 class="headline">Техническое задание для программиста 1С</h2>
			<p class="lead">
				Бывает, что стандартных возможностей 1С не&nbsp;хватает и&nbsp;нужен свой отчёт, новое поле или обработка.
				Тогда я&nbsp;пишу техническое задание и&nbsp;дальше сама общаюсь с&nbsp;программистом, чтобы вам не&nbsp;пришлось
				объяснять задачу дважды.
			</p>

			<h3 class="sub">Что в&nbsp;задании</h3>
			<ul class="inside">
				{#each inside as line (line)}
					<li>{line}</li>
				{/each}
			</ul>

			<p class="after">
				Пока программист работает, я&nbsp;отвечаю на&nbsp;его вопросы. Готовую доработку проверяю на&nbsp;ваших данных
				и, если цифры не&nbsp;совпадают, отправляю на&nbsp;исправление.
			</p>
			<p class="price">ТЗ и&nbsp;работа с&nbsp;программистом оплачиваются отдельно от&nbsp;настройки отчётов.</p>
		</div>

		<div class="side">
		<!-- лист задания: не копия реального документа, а схема того, как оно выглядит -->
		<figure class="doc" aria-hidden="true">
			<div class="page">
				<p class="doc-title">Техническое задание</p>
				<p class="doc-sub">Отчёт «Маржа по направлениям»</p>
				<p class="doc-h">1. Назначение</p>
				<p class="doc-p">Показать валовую прибыль по каждому направлению за месяц и с начала года.</p>
				<p class="doc-h">2. Источники данных</p>
				<p class="doc-p">Выручка и себестоимость из документов реализации, направление из карточки номенклатуры.</p>
				<p class="doc-h">3. Пример результата</p>
				<div class="doc-table">
					<span>Направление</span><span>Выручка</span><span>Маржа</span>
					<span>Опт</span><span class="num">4 120 000</span><span class="num">22%</span>
					<span>Розница</span><span class="num">2 380 000</span><span class="num">35%</span>
				</div>
				<p class="doc-h">4. Как проверить</p>
				<p class="doc-p">Итог по выручке совпадает с ОПиУ за тот же период.</p>
			</div>
		</figure>

		<div class="chat" role="group" aria-label="Пример переписки с программистом">
			{#each chat as m (m.from)}
				<div class="msg" class:me={m.me}>
					<p class="bubble"><span class="from">{m.from}</span>{m.text}</p>
				</div>
			{/each}
		</div>
		</div>
	</div>
</section>

<style>
	.brief {
		background: var(--color-red);
		color: #fff;
		padding-block: var(--space-section);
		overflow: hidden;
	}

	.grid {
		display: grid;
		grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
		gap: clamp(3rem, 6vw, 7rem);
		align-items: center;
	}

	.headline {
		max-width: 17ch;
	}

	.lead {
		margin-top: 1.5rem;
	}

	.sub {
		margin-top: 2.75rem;
		font-size: 1rem;
		font-weight: 600;
	}

	.inside {
		list-style: none;
		padding: 0;
		margin: 0.75rem 0 0;
		max-width: 36rem;
	}

	.inside li {
		padding-block: 0.85rem;
		border-top: 1px solid rgb(255 255 255 / 0.35);
		font-size: clamp(1.125rem, 1rem + 0.4vw, 1.375rem);
		font-family: var(--font-serif);
		line-height: 1.25;
	}

	.inside li:last-child {
		border-bottom: 1px solid rgb(255 255 255 / 0.35);
	}

	.after {
		margin-top: 1.75rem;
		max-width: 36rem;
		opacity: 0.92;
	}

	.price {
		margin-top: 1.25rem;
		display: inline-block;
		padding: 0.6rem 1rem;
		border-radius: 0.5rem;
		background: rgb(0 0 0 / 0.16);
		font-size: 0.9375rem;
		font-weight: 500;
	}

	.side {
		display: grid;
		justify-items: center;
	}

	.doc {
		margin: 0;
		width: min(100%, 26rem);
		rotate: 2.5deg;
	}

	.page {
		background: #fff;
		color: var(--color-ink);
		padding: 2.25rem 2rem 2.5rem;
		font-size: 0.8125rem;
		line-height: 1.45;
		box-shadow: 0 40px 80px -40px rgb(60 0 0 / 0.65);
	}

	.doc-title {
		font-family: var(--font-serif);
		font-size: 1.5rem;
		line-height: 1.1;
	}

	.doc-sub {
		margin-top: 0.25rem;
		color: var(--color-ink-2);
	}

	.doc-h {
		margin-top: 1.1rem;
		font-weight: 600;
	}

	.doc-p {
		margin-top: 0.2rem;
		color: var(--color-ink-2);
	}

	.doc-table {
		display: grid;
		grid-template-columns: 1fr auto auto;
		gap: 0.3rem 1rem;
		margin-top: 0.5rem;
		padding: 0.6rem 0;
		border-block: 1px solid var(--color-line);
	}

	.doc-table span:nth-child(-n + 3) {
		color: var(--color-ink-2);
	}

	.doc-table .num {
		text-align: right;
	}

	/* переписка лежит поверх нижнего края листа задания */
	.chat {
		position: relative;
		width: min(100%, 26rem);
		margin-top: -2.5rem;
		display: grid;
		gap: 0.6rem;
		translate: -1.5rem 0;
	}

	.msg {
		max-width: 85%;
	}

	.msg.me {
		justify-self: end;
	}

	.from {
		display: block;
		margin-bottom: 0.2rem;
		font-size: 0.8125rem;
		font-weight: 600;
		color: #ffb3b6;
	}

	.me .from {
		color: var(--color-red-deep);
	}

	.bubble {
		padding: 0.7rem 0.95rem;
		border-radius: 1rem 1rem 1rem 0.25rem;
		background: var(--color-ink);
		color: #fff;
		font-size: 0.9375rem;
		line-height: 1.4;
		box-shadow: 0 14px 30px -18px rgb(40 0 0 / 0.7);
	}

	.me .bubble {
		border-radius: 1rem 1rem 0.25rem 1rem;
		background: #fff;
		color: var(--color-ink);
	}

	@media (max-width: 899px) {
		.grid {
			grid-template-columns: minmax(0, 1fr);
		}
		.chat {
			translate: none;
			width: min(100%, 24rem);
			margin-top: -1.75rem;
		}
		.doc {
			width: min(88%, 24rem);
			rotate: 2deg;
		}
		.page {
			padding: 1.75rem 1.5rem 2rem;
		}
	}
</style>
