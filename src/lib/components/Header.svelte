<script lang="ts">
	import { nav } from '#lib/site.js';
	import { fly } from 'svelte/transition';
	import { cubicOut } from 'svelte/easing';
	import { ms } from '#lib/motion.js';

	let open = $state(false);
	let scrolled = $state(false);

	function onScroll() {
		scrolled = window.scrollY > 12;
	}

	$effect(() => {
		onScroll();
	});

	function onKey(e: KeyboardEvent) {
		if (e.key === 'Escape') open = false;
	}
</script>

<svelte:window onscroll={onScroll} onkeydown={onKey} />

<header
	class="sticky top-0 z-40 border-b transition-[background-color,border-color] duration-200"
	class:bg-paper={scrolled || open}
	class:border-line={scrolled || open}
	class:border-transparent={!scrolled && !open}
>
	<div class="wrap flex h-16 items-center justify-between gap-6 lg:h-[4.5rem]">
		<a href="#top" class="group flex items-center gap-3" aria-label="Марина Новожилова, на главную">
			<span class="mark" aria-hidden="true">
				<i></i><i></i><i></i>
			</span>
			<span class="leading-tight">
				<span class="block text-[0.98rem] font-semibold tracking-[-0.01em]">Марина Новожилова</span>
				<span class="hidden text-[0.78rem] text-ink-3 sm:block">управленческая отчётность в 1С</span>
			</span>
		</a>

		<nav class="hidden xl:block" aria-label="Разделы">
			<ul class="flex items-center gap-7 text-[0.95rem] whitespace-nowrap text-ink-2">
				{#each nav as item}
					<li><a class="navlink" href={item.href}>{item.label}</a></li>
				{/each}
			</ul>
		</nav>

		<div class="flex items-center gap-2">
			<a href="#contact" class="btn btn-primary hidden !min-h-11 sm:inline-flex">Обсудить задачу</a>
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
			class="border-t border-line bg-paper xl:hidden"
			aria-label="Разделы"
			transition:fly={{ y: -8, duration: ms(200), easing: cubicOut }}
		>
			<ul class="wrap flex flex-col py-3">
				{#each nav as item}
					<li>
						<a
							class="flex min-h-12 items-center border-b border-line-2 text-[1.05rem]"
							href={item.href}
							onclick={() => (open = false)}>{item.label}</a
						>
					</li>
				{/each}
				<li class="pt-4 pb-2">
					<a href="#contact" class="btn btn-primary w-full" onclick={() => (open = false)}
						>Обсудить задачу</a
					>
				</li>
			</ul>
		</nav>
	{/if}
</header>

<style>
	.mark {
		display: grid;
		gap: 3px;
		width: 34px;
		height: 34px;
		padding: 8px 7px;
		border-radius: 9px;
		background: var(--color-ink);
	}

	.mark i {
		display: block;
		height: 3px;
		border-radius: 2px;
		background: var(--color-group);
	}

	.mark i:nth-child(1) {
		width: 100%;
	}
	.mark i:nth-child(2) {
		width: 65%;
	}
	.mark i:nth-child(3) {
		width: 82%;
		background: var(--color-signal);
	}

	.navlink {
		position: relative;
		padding: 0.4rem 0;
		transition: color 150ms ease-out;
	}

	@media (hover: hover) {
		.navlink:hover {
			color: var(--color-ink);
		}
	}

	.burger {
		display: grid;
		place-items: center;
		flex-shrink: 0;
		width: 44px;
		height: 44px;
		border-radius: 999px;
		border: 1px solid var(--color-line);
		background: var(--color-sheet);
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
		background: var(--color-ink);
		border-radius: 2px;
		transition-property: transform, translate, rotate;
		transition-duration: 200ms;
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
