<script lang="ts">
	import '@fontsource-variable/geologica';
	import '@fontsource-variable/cormorant-garamond';
	import '@fontsource-variable/cormorant-garamond/wght-italic.css';
	import '../app.css';
	import { onMount } from 'svelte';
	import type { LayoutProps } from './$types';

	let { children }: LayoutProps = $props();

	// Плавная прокрутка только для мыши и тачпада и только без reduced motion
	onMount(() => {
		const fine = window.matchMedia('(pointer: fine)').matches;
		const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		if (!fine || reduced) return;

		let raf = 0;
		let destroyed = false;
		let lenis: { raf(t: number): void; destroy(): void } | null = null;

		import('lenis').then(({ default: Lenis }) => {
			if (destroyed) return;
			const l = new Lenis({ lerp: 0.11, anchors: { offset: -72 } });
			lenis = l;
			(window as unknown as { __lenis?: unknown }).__lenis = l;
			const loop = (t: number) => {
				l.raf(t);
				raf = requestAnimationFrame(loop);
			};
			raf = requestAnimationFrame(loop);
		});

		return () => {
			destroyed = true;
			cancelAnimationFrame(raf);
			lenis?.destroy();
		};
	});
</script>

{@render children()}
