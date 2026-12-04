// Контакты. ЗАМЕНИТЬ на реальные данные Марины перед публикацией.
export const contacts = {
	phoneLabel: '+7 (000) 000-00-00',
	phoneHref: 'tel:+70000000000',
	telegram: 'https://t.me/username',
	whatsapp: 'https://wa.me/70000000000',
	email: 'mail@example.ru'
};

export const nav = [
	{ href: '#reports', label: 'Отчёты' },
	{ href: '#systems', label: 'Какие 1С' },
	{ href: '#directories', label: 'Справочники' },
	{ href: '#programmer', label: 'ТЗ для программиста' },
	{ href: '#about', label: 'Обо мне' }
];

/** Формат суммы: 1 234 567 с узким неразрывным пробелом и настоящим минусом */
export function money(v: number, sign = false): string {
	const abs = Math.abs(Math.round(v))
		.toString()
		.replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
	if (v < 0) return '−' + abs;
	if (sign && v > 0) return '+' + abs;
	return abs;
}
