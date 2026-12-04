// Svelte-переходы идут через Web Animations API, глобальный CSS-сброс их не касается.
// Поэтому длительность каждого перехода пропускаем через ms(): при reduced motion она 0.
export function reducedMotion(): boolean {
	return typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function ms(value: number): number {
	return reducedMotion() ? 0 : value;
}
