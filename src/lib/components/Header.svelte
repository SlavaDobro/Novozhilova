<script lang="ts">
	import { onMount, tick } from 'svelte';
	import { fade } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { nav, contacts } from '#lib/site.js';
	import { ms } from '#lib/motion.js';

	let solid = $state(false);
	let open = $state(false);
	let toggle: HTMLButtonElement;
	let panel: HTMLElement | undefined = $state();

	onMount(() => {
		const cover = document.getElementById('top');
		let raf = 0;
		const check = () => {
			raf = 0;
			const edge = cover ? cover.offsetHeight - 72 : 400;
			solid = window.scrollY > edge;
		};
		const onScroll = () => {
			if (!raf) raf = requestAnimationFrame(check);
		};
		check();
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll);
		return () => {
			window.removeEventListener('scroll', onScroll);
			window.removeEventListener('resize', onScroll);
			cancelAnimationFrame(raf);
		};
	});

	async function setOpen(v: boolean) {
		open = v;
		document.documentElement.style.overflow = v ? 'hidden' : '';
		for (const el of document.querySelectorAll<HTMLElement>('main, footer, .skip')) el.inert = v;
		await tick();
		if (v) panel?.querySelector<HTMLElement>('a')?.focus();
		else toggle?.focus();
	}

	function onKey(e: KeyboardEvent) {
		if (!open) return;
		if (e.key === 'Escape') setOpen(false);
		if (e.key === 'Tab' && panel) {
			const items = [toggle, ...panel.querySelectorAll<HTMLElement>('a')];
			const i = items.indexOf(document.activeElement as HTMLElement);
			if (e.shiftKey && i <= 0) {
				e.preventDefault();
				items[items.length - 1].focus();
			} else if (!e.shiftKey && i === items.length - 1) {
				e.preventDefault();
				items[0].focus();
			}
		}
	}

	// меню закрывается, когда ширина дорастает до полной навигации
	onMount(() => {
		const mq = window.matchMedia('(min-width: 1180px)');
		const onChange = () => mq.matches && open && setOpen(false);
		mq.addEventListener('change', onChange);
		return () => mq.removeEventListener('change', onChange);
	});

	// открытие меню: шторка опускается сверху; закрытие короче
	function curtain(_node: Element, { duration }: { duration: number }) {
		return {
			duration,
			easing: cubicOut,
			css: (t: number) => `clip-path: inset(0 0 ${(1 - t) * 100}% 0)`
		};
	}
</script>

<svelte:window onkeydown={onKey} />

<header class="bar" class:solid class:open>
	<div class="row wrap">
		<a href="#top" class="brand">
			<span class="brand-cover" aria-hidden={solid}>Управленческий учёт в&nbsp;1С</span>
			<span class="brand-solid serif" aria-hidden={!solid}>Марина Finance</span>
		</a>

		<nav class="links" aria-label="Разделы">
			{#each nav as item (item.href)}
				<a href={item.href}>{item.label}</a>
			{/each}
		</nav>

		<a href="#contact" class="btn write" class:btn-white={!solid} class:btn-red={solid}>Написать</a>

		<button
			bind:this={toggle}
			type="button"
			class="menu-btn"
			aria-expanded={open}
			aria-controls="menu"
			onclick={() => setOpen(!open)}
		>
			<span class="menu-label">{open ? 'Закрыть' : 'Меню'}</span>
			<span class="menu-icon" aria-hidden="true"></span>
		</button>
	</div>
</header>

{#if open}
	<div
		id="menu"
		class="menu on-red"
		bind:this={panel}
		in:curtain={{ duration: ms(320) }}
		out:fade={{ duration: ms(150) }}
	>
		<nav class="wrap menu-inner" aria-label="Разделы">
			{#each nav as item (item.href)}
				<a href={item.href} class="serif" onclick={() => setOpen(false)}>{item.label}</a>
			{/each}
			<div class="menu-contacts">
				<a href={contacts.telegram} class="btn btn-white" rel="noopener" target="_blank">Telegram<span class="sr-only"> (в новой вкладке)</span></a>
				<a href={contacts.whatsapp} class="btn btn-outline-white" rel="noopener" target="_blank">WhatsApp<span class="sr-only"> (в новой вкладке)</span></a>
			</div>
		</nav>
	</div>
{/if}

<style>
	.bar {
		position: fixed;
		inset: 0 0 auto;
		z-index: 40;
		color: #fff;
		background: var(--color-red);
		transition-property: background-color, color, box-shadow;
		transition-duration: 200ms;
		transition-timing-function: ease-out;
	}

	.bar.solid {
		background: rgb(255 255 255 / 0.96);
		color: var(--color-ink);
		box-shadow: 0 1px 0 var(--color-line);
	}

	@supports (backdrop-filter: blur(1px)) {
		.bar.solid {
			background: rgb(255 255 255 / 0.86);
			backdrop-filter: blur(14px) saturate(1.4);
		}
	}

	/* поверх открытого меню шапка снова красная */
	.bar.open {
		background: var(--color-red);
		color: #fff;
		box-shadow: none;
		backdrop-filter: none;
	}

	.row {
		display: flex;
		align-items: center;
		gap: 1.5rem;
		height: 4rem;
	}

	.brand {
		position: relative;
		display: grid;
		text-decoration: none;
		margin-right: auto;
		min-height: 2.75rem;
		align-items: center;
	}

	.brand > span {
		grid-area: 1 / 1;
		transition-property: opacity, translate;
		transition-duration: 200ms;
		transition-timing-function: ease-out;
		white-space: nowrap;
	}

	.brand-cover {
		font-size: 0.9375rem;
		font-weight: 500;
	}

	.brand-solid {
		font-size: 1.625rem;
		line-height: 1;
		opacity: 0;
		translate: 0 4px;
	}

	.solid:not(.open) .brand-cover {
		opacity: 0;
		translate: 0 -4px;
	}

	.solid:not(.open) .brand-solid {
		opacity: 1;
		translate: 0 0;
	}

	.links {
		display: none;
		gap: 0.25rem;
	}

	.links a {
		padding: 0.6rem 0.75rem;
		font-size: 0.9375rem;
		font-weight: 500;
		text-decoration: none;
		border-radius: 999px;
		transition: background-color 150ms ease-out;
	}

	@media (hover: hover) {
		.links a:hover {
			background: rgb(255 255 255 / 0.14);
		}
		.solid .links a:hover {
			background: rgb(21 26 40 / 0.06);
		}
	}

	.write {
		min-height: 2.75rem;
		padding: 0 1.25rem;
		font-size: 0.9375rem;
	}

	.menu-btn {
		min-height: 2.75rem;
		min-width: 5.5rem;
		padding: 0 1rem;
		border-radius: 999px;
		font: inherit;
		font-weight: 600;
		font-size: 0.9375rem;
		color: inherit;
		background: transparent;
		border: 1.5px solid currentColor;
		cursor: pointer;
	}

	.open .write {
		visibility: hidden;
	}

	.menu-icon {
		display: none;
	}

	/* телефон: «Написать» всегда под рукой, меню сжимается до круглой кнопки со значком */
	@media (max-width: 639px) {
		.row {
			gap: 0.5rem;
		}
		.brand > .brand-cover {
			white-space: normal;
			max-width: 8.5rem;
			font-size: 0.875rem;
			line-height: 1.2;
		}
		/* имя в две строки, как логотип: «Марина» над «Finance» */
		.brand > .brand-solid {
			white-space: normal;
			width: min-content;
			font-size: 1.25rem;
			line-height: 0.95;
		}
		.write {
			padding: 0 1.1rem;
		}
		.menu-btn {
			position: relative;
			display: grid;
			place-items: center;
			min-width: 2.75rem;
			width: 2.75rem;
			padding: 0;
		}
		.menu-label {
			position: absolute;
			width: 1px;
			height: 1px;
			overflow: hidden;
			clip-path: inset(50%);
			white-space: nowrap;
		}
		.menu-icon,
		.menu-icon::before {
			display: block;
			width: 1.125rem;
			height: 1.5px;
			border-radius: 1px;
			background: currentColor;
			transition-property: translate, rotate;
			transition-duration: 200ms;
			transition-timing-function: var(--ease-out-soft);
		}
		.menu-icon {
			position: relative;
			translate: 0 -3px;
		}
		.menu-icon::before {
			content: '';
			position: absolute;
			top: 6px;
		}
		.open .menu-icon {
			translate: 0 0;
			rotate: 45deg;
		}
		.open .menu-icon::before {
			top: 0;
			rotate: -90deg;
		}
	}

	/* самые узкие экраны: подпись над обложкой переносится в две строки */
	@media (max-width: 374px) {
		.write {
			padding: 0 0.8rem;
		}
	}

	@media (min-width: 1180px) {
		.links {
			display: flex;
		}
		.menu-btn {
			display: none;
		}
	}

	.menu {
		position: fixed;
		inset: 0;
		z-index: 39;
		background: var(--color-red);
		color: #fff;
		overflow-y: auto;
		overscroll-behavior: contain;
	}

	.menu-inner {
		display: flex;
		flex-direction: column;
		padding-top: 6rem;
		padding-bottom: 2.5rem;
		min-height: 100%;
	}

	.menu-inner > a {
		font-size: clamp(2.25rem, 9vw, 3.5rem);
		line-height: 1.15;
		padding: 0.35rem 0;
		text-decoration: none;
		border-bottom: 1px solid rgb(255 255 255 / 0.3);
	}

	.menu-contacts {
		display: flex;
		flex-wrap: wrap;
		gap: 0.75rem;
		margin-top: auto;
		padding-top: 2.5rem;
	}
</style>
