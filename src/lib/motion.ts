// Svelte-переходы идут через Web Animations API, глобальный CSS-сброс их не касается.
// Поэтому длительность каждого перехода пропускаем через ms(): при reduced motion она 0.
export function reducedMotion(): boolean {
	return typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function ms(value: number): number {
	return reducedMotion() ? 0 : value;
}

/** Добавляет класс `on`, когда элемент впервые попадает в экран. Один раз. */
export function inview(node: HTMLElement, threshold = 0.3) {
	if (reducedMotion() || !('IntersectionObserver' in window)) {
		node.classList.add('on');
		return;
	}
	const io = new IntersectionObserver(
		(entries) => {
			if (entries.some((e) => e.isIntersecting)) {
				node.classList.add('on');
				io.disconnect();
			}
		},
		{ threshold }
	);
	io.observe(node);
	return { destroy: () => io.disconnect() };
}
