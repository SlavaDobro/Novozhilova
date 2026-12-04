<script lang="ts">
	import { nav } from '#lib/site.js';
	import { fly } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { ms } from '#lib/motion.js';

	let open = $state(false);
	let scrolled = $state(false);

	function onScroll() {
		scrolled = window.scrollY > 24;
	}

	$effect(() => {
		onScroll();
	});

	function onKey(e: KeyboardEvent) {
		if (e.key === 'Escape') open = false;
	}
</script>

<svelte:window onscroll={onScroll} onkeydown={onKey} />

<header class="bar on-dark" class:solid={scrolled || open}>
	<div class="wrap flex h-[4.25rem] items-center justify-between gap-6 lg:h-20">
		<a href="#top" class="flex items-center gap-3.5" aria-label="Марина Новожилова, на главную">
			<span class="mono serif" aria-hidden="true">МН</span>
			<span class="leading-tight">
				<span class="block text-[0.98rem] font-[450] tracking-[0.01em] text-white">Марина Новожилова</span>
				<span class="hidden text-[0.78rem] text-white/55 sm:block">управленческая отчётность в 1С</span>
			</span>
		</a>

		<nav class="hidden xl:block" aria-label="Разделы">
			<ul class="flex items-center gap-8 text-[0.93rem] whitespace-nowrap text-white/70">
				{#each nav as item}
					<li><a class="navlink" href={item.href}>{item.label}</a></li>
				{/each}
			</ul>
		</nav>

		<div class="flex items-center gap-3">
			<a href="#contact" class="btn btn-primary hidden !min-h-11 !px-5 sm:inline-flex">Обсудить задачу</a>
			<button
				type="button"
				class="burger xl:hidden"
				aria-expanded={open}
				aria-controls="mobile-nav"
				aria-label={open ? 'Закрыть меню' : 'Открыть меню'}
				onclick={() => (open = !open)}
			>
				<span class:open></span>
			</button>
		</div>
	</div>

	{#if open}
		<nav
			id="mobile-nav"
			class="border-t border-white/10 xl:hidden"
			aria-label="Разделы"
			transition:fly={{ y: -8, duration: ms(220), easing: cubicOut }}
		>
			<ul class="wrap flex flex-col pt-2 pb-6">
				{#each nav as item}
					<li>
						<a
							class="serif flex min-h-14 items-center border-b border-white/10 text-[1.6rem] text-white"
							href={item.href}
							onclick={() => (open = false)}>{item.label}</a
						>
					</li>
				{/each}
				<li class="pt-6">
					<a href="#contact" class="btn btn-primary w-full" onclick={() => (open = false)}>Обсудить задачу</a>
				</li>
			</ul>
		</nav>
	{/if}
</header>

<style>
	.bar {
		position: fixed;
		inset: 0 0 auto 0;
		z-index: 40;
		background: var(--color-night);
		border-bottom: 1px solid transparent;
		transition-property: background-color, border-color, backdrop-filter;
		transition-duration: 300ms;
		transition-timing-function: ease-out;
	}

	.bar.solid {
		background: rgb(13 20 36 / 0.92);
		border-bottom-color: rgb(255 255 255 / 0.08);
		backdrop-filter: blur(14px) saturate(1.2);
		-webkit-backdrop-filter: blur(14px) saturate(1.2);
	}

	.mono {
		display: grid;
		place-items: center;
		width: 2.6rem;
		height: 2.6rem;
		border: 1px solid rgb(203 181 140 / 0.55);
		border-radius: 999px;
		color: var(--color-champagne);
		font-size: 1.05rem;
		font-weight: 500;
		letter-spacing: 0.04em;
	}

	.navlink {
		position: relative;
		padding: 0.4rem 0;
		transition: color 150ms ease-out;
	}

	.navlink::after {
		content: '';
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: var(--color-champagne);
		scale: 0 1;
		transform-origin: left;
		transition: scale 300ms var(--ease-out-soft);
	}

	@media (hover: hover) {
		.navlink:hover {
			color: #fff;
		}
		.navlink:hover::after {
			scale: 1 1;
		}
	}

	.burger {
		display: grid;
		place-items: center;
		flex-shrink: 0;
		width: 44px;
		height: 44px;
		border-radius: 999px;
		border: 1px solid rgb(255 255 255 / 0.22);
	}

	@media (min-width: 1280px) {
		.burger {
			display: none;
		}
	}

	.burger span,
	.burger span::before {
		display: block;
		width: 18px;
		height: 1.5px;
		background: #fff;
		border-radius: 2px;
		transition-property: translate, rotate, top;
		transition-duration: 220ms;
		transition-timing-function: cubic-bezier(0.2, 0, 0, 1);
	}

	.burger span {
		position: relative;
		translate: 0 -3px;
	}

	.burger span::before {
		content: '';
		position: absolute;
		top: 6px;
	}

	.burger span.open {
		translate: 0 0;
		rotate: 45deg;
	}

	.burger span.open::before {
		top: 0;
		rotate: -90deg;
	}
</style>
