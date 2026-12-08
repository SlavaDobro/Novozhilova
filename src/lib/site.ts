// Контакты. ЗАМЕНИТЬ на реальные данные Марины перед публикацией.
export const contacts = {
	telegram: 'https://t.me/username',
	telegramLabel: '@username',
	whatsapp: 'https://wa.me/70000000000',
	phoneLabel: '+7 (000) 000-00-00',
	phoneHref: 'tel:+70000000000',
	email: 'mail@example.ru'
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
