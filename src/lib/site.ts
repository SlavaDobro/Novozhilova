// Контакты Марины. WhatsApp на том же номере, что и телефон.
export const contacts = {
	telegram: 'https://t.me/Mapina_finance',
	telegramLabel: '@Mapina_finance',
	whatsapp: 'https://wa.me/79610256900',
	phoneLabel: '+7 (961) 025-69-00',
	phoneHref: 'tel:+79610256900',
	email: 'mapina.yar@gmail.com'
};

/*
 * Факты о Марине. Пока поля пустые, соответствующие блоки на сайте не показываются.
 * Заполните, и они появятся сами:
 *   experience — короткая строка, например «12 лет в 1С»
 *   certificates — например ['1С:Специалист по УНФ']
 *   cases — кейсы: заголовок и пара предложений о результате
 *   reviews — отзывы: текст, имя, должность и компания
 */
export const facts: {
	experience: string;
	certificates: string[];
	cases: { title: string; text: string }[];
	reviews: { text: string; name: string; role: string }[];
} = {
	experience: '',
	certificates: [],
	cases: [],
	reviews: []
};

export const nav = [
	{ href: '#reports', label: 'Отчёты' },
	{ href: '#directories', label: 'Справочники' },
	{ href: '#versions', label: 'Версии' },
	{ href: '#brief', label: 'ТЗ программисту' },
	{ href: '#about', label: 'Вопросы' }
];
