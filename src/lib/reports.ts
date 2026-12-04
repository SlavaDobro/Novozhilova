// Примеры отчётов с условными цифрами. Суммы сходятся между собой.

export type Line = {
	label: string;
	value: number | string;
	kind: 'total' | 'group' | 'item';
	/** строка видна только в подробной версии */
	detail?: boolean;
};

export type Report = {
	id: string;
	tab: string;
	title: string;
	question: string;
	text: string;
	setup: string[];
	period: string;
	lines: Line[];
};

export const reports: Report[] = [
	{
		id: 'dds',
		tab: 'ДДС',
		title: 'Движение денежных средств',
		question: 'Откуда пришли деньги и куда ушли',
		text: 'Показывает реальные деньги на счетах и в кассе: сколько поступило, на что потрачено, сколько осталось. Помогает заранее увидеть кассовый разрыв.',
		setup: [
			'Статьи движения денег под ваш бизнес',
			'Правила, по которым платежи попадают в нужную статью',
			'Разрезы по счетам, направлениям и проектам'
		],
		period: 'март',
		lines: [
			{ label: 'Остаток на начало', value: 240000, kind: 'total' },
			{ label: 'Поступления', value: 508500, kind: 'group' },
			{ label: 'Оплата от покупателей', value: 508500, kind: 'item', detail: true },
			{ label: 'Выплаты', value: -516800, kind: 'group' },
			{ label: 'Закупка товаров', value: -225300, kind: 'item', detail: true },
			{ label: 'Оплата труда', value: -148200, kind: 'item', detail: true },
			{ label: 'Аренда', value: -62000, kind: 'item', detail: true },
			{ label: 'Налоги и взносы', value: -57300, kind: 'item', detail: true },
			{ label: 'Реклама', value: -24000, kind: 'item', detail: true },
			{ label: 'Остаток на конец', value: 231700, kind: 'total' }
		]
	},
	{
		id: 'pnl',
		tab: 'ОПиУ',
		title: 'Отчёт о прибылях и убытках',
		question: 'Заработал ли бизнес и на чём',
		text: 'Считает прибыль по начислению, а не по деньгам на счёте. Видно, какая выручка, сколько съедает себестоимость и какие расходы тянут прибыль вниз.',
		setup: [
			'Статьи доходов и расходов',
			'Распределение общих расходов по направлениям',
			'Валовую, операционную и чистую прибыль'
		],
		period: 'март',
		lines: [
			{ label: 'Выручка', value: 2480000, kind: 'total' },
			{ label: 'Себестоимость продаж', value: -1390000, kind: 'item' },
			{ label: 'Валовая прибыль', value: 1090000, kind: 'total' },
			{ label: 'Коммерческие расходы', value: -312000, kind: 'group' },
			{ label: 'Доставка', value: -118000, kind: 'item', detail: true },
			{ label: 'Реклама', value: -96000, kind: 'item', detail: true },
			{ label: 'Прочие коммерческие', value: -98000, kind: 'item', detail: true },
			{ label: 'Управленческие расходы', value: -404000, kind: 'group' },
			{ label: 'Оплата труда', value: -296000, kind: 'item', detail: true },
			{ label: 'Аренда', value: -62000, kind: 'item', detail: true },
			{ label: 'Связь и сервисы', value: -46000, kind: 'item', detail: true },
			{ label: 'Операционная прибыль', value: 374000, kind: 'total' },
			{ label: 'Налог', value: -74800, kind: 'item' },
			{ label: 'Чистая прибыль', value: 299200, kind: 'total' }
		]
	},
	{
		id: 'balance',
		tab: 'Баланс',
		title: 'Управленческий баланс',
		question: 'Что есть у бизнеса и кому он должен',
		text: 'Собирает в одну картину деньги, товар, долги покупателей и ваши долги. Сразу видно, сколько в бизнесе собственных денег и где они заморожены.',
		setup: [
			'Управленческую версию баланса, не бухгалтерскую',
			'Группировку активов и обязательств под ваши вопросы',
			'Сверку с ДДС и ОПиУ, чтобы цифры сходились'
		],
		period: 'на 31 марта',
		lines: [
			{ label: 'Активы', value: 4120000, kind: 'group' },
			{ label: 'Деньги', value: 231700, kind: 'item', detail: true },
			{ label: 'Товары на складе', value: 1860000, kind: 'item', detail: true },
			{ label: 'Долги покупателей', value: 1148300, kind: 'item', detail: true },
			{ label: 'Основные средства', value: 880000, kind: 'item', detail: true },
			{ label: 'Обязательства', value: 1840000, kind: 'group' },
			{ label: 'Долги поставщикам', value: 1240000, kind: 'item', detail: true },
			{ label: 'Кредиты и займы', value: 600000, kind: 'item', detail: true },
			{ label: 'Собственный капитал', value: 2280000, kind: 'total' }
		]
	}
];
