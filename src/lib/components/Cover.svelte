<script lang="ts">
	import { onMount } from 'svelte';
	import { asset } from '$app/paths';

	// пробел внутри названия неразрывный: каждая буква в своей ячейке
	const name = 'Марина Finance'.replace(' ', '\u00a0');
	let mast: HTMLElement;

	// название журнала точно по ширине полосы, как на настоящей обложке
	onMount(() => {
		const fit = () => {
			const word = mast.querySelector<HTMLElement>('.word');
			if (!word) return;
			mast.style.fontSize = '100px';
			const width = word.getBoundingClientRect().width;
			if (width) mast.style.fontSize = (100 * mast.clientWidth) / width * 0.995 + 'px';
		};
		fit();
		document.fonts?.ready.then(fit);
		const ro = new ResizeObserver(fit);
		ro.observe(mast);
		window.addEventListener('resize', fit);
		return () => {
			ro.disconnect();
			window.removeEventListener('resize', fit);
		};
	});
</script>

<section id="top" class="cover on-red">
	<div class="wrap grid-cover">
		<h1 class="mast serif" bind:this={mast}>
			<span class="sr-only">Марина Finance, управленческий учёт в&nbsp;1С</span>
			<span class="word" aria-hidden="true">
				{#each name as ch, i}
					<span class="ch"><span style="--i: {i}">{ch}</span></span>
				{/each}
			</span>
		</h1>

		<p class="motto serif">Превращаю хаос в&nbsp;управляемую систему</p>

		<figure class="photo">
			<div class="frame">
				<img
					src={asset('img/marina-hero-720.webp')}
					srcset="{asset('img/marina-hero-720.webp')} 720w, {asset('img/marina-hero-1400.webp')} 1400w"
					sizes="(min-width: 900px) 34vw, 100vw"
					alt="Марина Finance в белой рубашке, тёмный пиджак на плече"
					width="1400"
					height="2099"
					fetchpriority="high"
				/>
			</div>
			<figcaption>Марина Finance, специалист по&nbsp;управленческому учёту в&nbsp;1С</figcaption>
		</figure>

		<div class="lines left">
			<a class="cl" href="#reports">
				<span class="cl-title serif">ДДС, ОПиУ и&nbsp;баланс в&nbsp;вашей&nbsp;1С</span>
				<span class="cl-text">УНФ, УТ, КА, ERP или отраслевая конфигурация. Учитываю, что умеет ваш релиз</span>
			</a>
			<a class="cl" href="#directories">
				<span class="cl-title serif">Почему отчёты не&nbsp;сходятся</span>
				<span class="cl-text">Обычно причина в&nbsp;справочниках: неверно настроены статьи, номенклатура или используются неверные операции</span>
			</a>
		</div>

		<div class="lines right">
			<a class="cl" href="#versions">
				<span class="cl-title serif">Один отчёт, три версии</span>
				<span class="cl-text">Собственник видит итоги, финансист расшифровку по&nbsp;статьям</span>
			</a>
			<a class="cl" href="#brief">
				<span class="cl-title serif">ТЗ для программиста&nbsp;1С</span>
				<span class="cl-text">Если без доработки не&nbsp;обойтись, пишу задание и&nbsp;сама общаюсь с&nbsp;программистом</span>
			</a>
			<a class="btn btn-white cta" href="#contact">Написать Марине Finance</a>
		</div>
	</div>
</section>

<style>
	.cover {
		background: var(--color-red);
		color: #fff;
		padding-top: 4rem;
		padding-bottom: clamp(2.5rem, 5vw, 4rem);
		overflow: hidden;
	}

	.grid-cover {
		display: grid;
		grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr) minmax(0, 1fr);
		column-gap: clamp(1.25rem, 3vw, 3rem);
		border-top: 1px solid rgb(255 255 255 / 0.45);
	}

	.mast {
		grid-column: 1 / -1;
		grid-row: 1;
		margin-top: 0.05em;
		/* до подгонки скриптом: близкое значение, чтобы не прыгало */
		font-size: calc((100vw - 2 * clamp(1rem, 3.4vw, 3rem)) / 8.3);
		line-height: 0.92;
		white-space: nowrap;
		text-align: center;
		letter-spacing: -0.01em;
	}

	.word {
		display: inline-block;
	}

	.ch {
		display: inline-block;
		overflow: hidden;
		vertical-align: top;
		padding-bottom: 0.06em;
	}

	.ch > span {
		display: inline-block;
		animation: rise 1.1s var(--ease-cover) both;
		animation-delay: calc(var(--i) * 45ms + 120ms);
	}

	@keyframes rise {
		from {
			transform: translateY(105%);
		}
	}

	/* строка под названием журнала, как девиз на обложке */
	.motto {
		grid-column: 1 / -1;
		grid-row: 2;
		margin-top: clamp(0.5rem, 1.2vw, 1rem);
		padding-top: clamp(0.6rem, 1.2vw, 1rem);
		border-top: 1px solid rgb(255 255 255 / 0.45);
		font-size: clamp(1.3125rem, 0.9rem + 1.5vw, 2.25rem);
		line-height: 1.15;
		text-align: center;
		text-wrap: balance;
		animation: lines 0.4s var(--ease-out-soft) 0.55s both;
	}

	.photo {
		grid-column: 2;
		grid-row: 3 / span 2;
		margin: clamp(0.75rem, 1.6vw, 1.5rem) 0 0;
	}

	.frame {
		overflow: hidden;
		background: #e9ebed;
		animation: reveal 1.3s var(--ease-cover) 0.45s both;
	}

	.frame img {
		display: block;
		width: 100%;
		height: auto;
		animation: settle 1.3s var(--ease-cover) 0.45s both;
	}

	@keyframes reveal {
		from {
			clip-path: inset(100% 0 0 0);
		}
		to {
			clip-path: inset(0 0 0 0);
		}
	}

	@keyframes settle {
		from {
			transform: scale(1.06);
		}
	}

	figcaption {
		margin-top: 0.6rem;
		font-size: 0.8125rem;
	}

	.lines {
		grid-row: 3;
		display: flex;
		flex-direction: column;
		gap: clamp(1.5rem, 2.6vw, 2.25rem);
		padding-top: clamp(1.25rem, 3vw, 2.5rem);
		animation: lines 0.4s var(--ease-out-soft) 0.7s both;
	}

	@keyframes lines {
		from {
			opacity: 0;
			transform: translateY(12px);
		}
	}

	.left {
		grid-column: 1;
	}

	.right {
		grid-column: 3;
	}

	.cl {
		display: block;
		text-decoration: none;
		max-width: 22rem;
	}

	.cl-title {
		display: block;
		font-size: clamp(1.5rem, 1rem + 1.2vw, 2.25rem);
		line-height: 1.08;
		text-decoration-line: underline;
		text-decoration-color: transparent;
		text-decoration-thickness: 1px;
		text-underline-offset: 0.14em;
		transition: text-decoration-color 150ms ease-out;
	}

	@media (hover: hover) {
		.cl:hover .cl-title {
			text-decoration-color: currentColor;
		}
	}

	.cl-text {
		display: block;
		margin-top: 0.5rem;
		font-size: 0.9375rem;
		line-height: 1.45;
		opacity: 0.9;
		max-width: 19rem;
	}

	.cta {
		align-self: flex-start;
	}

	@media (max-width: 899px) {
		.grid-cover {
			grid-template-columns: minmax(0, 1fr);
		}
		.mast,
		.motto {
			grid-row: auto;
		}
		.motto {
			text-align: start;
		}
		.photo {
			grid-column: 1;
			grid-row: auto;
			margin-top: 0.875rem;
		}
		.frame {
			aspect-ratio: 4 / 4.5;
		}
		.frame img {
			height: 100%;
			object-fit: cover;
			object-position: 50% 14%;
		}
		.lines {
			grid-row: auto;
			padding-top: 2rem;
			gap: 1.75rem;
		}
		.left,
		.right {
			grid-column: 1;
		}
		.right {
			padding-top: 1.75rem;
		}
	}

	@media (min-width: 900px) and (max-height: 820px) {
		.frame {
			aspect-ratio: 4 / 5;
		}
		.frame img {
			height: 100%;
			object-fit: cover;
			object-position: 50% 12%;
		}
	}
</style>
