<script lang="ts">
	import { onMount } from 'svelte';
	import { asset } from '$app/paths';

	const name = 'Новожилова';

	// штрихкод номера: ширины полос, как у настоящего EAN, только выдуманные
	const bars = [2, 1, 1, 3, 1, 2, 2, 1, 3, 1, 1, 2, 1, 3, 2, 1, 1, 2, 3, 1, 2, 1, 1, 3, 1, 2, 2, 1, 1, 2, 3, 1];
	const barcode = bars.reduce<{ x: number; w: number }[]>((acc, w, i) => {
		const x = acc.length ? acc[acc.length - 1].x + acc[acc.length - 1].w + (i % 3 === 0 ? 2 : 1.4) : 0;
		acc.push({ x, w: w * 1.2 });
		return acc;
	}, []);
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
			<span class="sr-only">Марина Новожилова, управленческий учёт в&nbsp;1С</span>
			<span class="word" aria-hidden="true">
				{#each name as ch, i}
					<span class="ch"><span style="--i: {i}">{ch}</span></span>
				{/each}
			</span>
		</h1>

		<figure class="photo">
			<div class="frame">
				<img
					src={asset('img/marina-hero-720.webp')}
					srcset="{asset('img/marina-hero-720.webp')} 720w, {asset('img/marina-hero-1400.webp')} 1400w"
					sizes="(min-width: 900px) 34vw, 100vw"
					alt="Марина Новожилова в белой рубашке, тёмный пиджак на плече"
					width="1400"
					height="2099"
					fetchpriority="high"
				/>
			</div>
			<figcaption>Марина Новожилова, специалист по&nbsp;управленческому учёту в&nbsp;1С</figcaption>
		</figure>

		<div class="lines left">
			<a class="cl" href="#reports">
				<span class="cl-title serif">ДДС, ОПиУ и&nbsp;баланс в&nbsp;вашей&nbsp;1С</span>
				<span class="cl-text">УНФ, УТ, КА, ERP или отраслевая конфигурация. Учитываю, что умеет ваш релиз</span>
			</a>
			<a class="cl" href="#directories">
				<span class="cl-title serif">Почему отчёты не&nbsp;сходятся</span>
				<span class="cl-text">Обычно причина в&nbsp;справочниках: дубли статей и&nbsp;платежи в&nbsp;«Прочем»</span>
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
			<a class="btn btn-white cta" href="#contact">Написать Марине</a>
		</div>

		<div class="issue">
			<svg class="code" viewBox="0 0 {Math.ceil(barcode[barcode.length - 1].x + 4)} 40" aria-hidden="true">
				{#each barcode as b, i (i)}
					<rect x={b.x} y="0" width={b.w} height={i === 0 || i === barcode.length - 1 || i === 16 ? 40 : 34} fill="currentColor" />
				{/each}
			</svg>
			<p class="issue-num num">1 294 600</p>
			<p class="issue-text">Выпуск о&nbsp;деньгах, прибыли и&nbsp;балансе. Цена номера&nbsp;— после разбора вашей базы.</p>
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
		margin-top: 0.05em;
		/* до подгонки скриптом: близкое значение, чтобы не прыгало */
		font-size: calc((100vw - 2 * clamp(1rem, 3.4vw, 3rem)) / 6.05);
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

	.photo {
		grid-column: 2;
		grid-row: 2 / span 2;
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
		grid-row: 2;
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

	/* штрихкод внизу обложки, как на журнале в киоске */
	.issue {
		grid-column: 1;
		grid-row: 3;
		align-self: end;
		display: grid;
		grid-template-columns: auto minmax(0, 1fr);
		column-gap: 1rem;
		align-items: end;
		padding: 0.9rem 1rem 0.8rem;
		background: #fff;
		color: var(--color-ink);
		max-width: 20rem;
		animation: lines 0.4s var(--ease-out-soft) 0.8s both;
	}

	.code {
		grid-row: span 2;
		display: block;
		width: 6.5rem;
		height: auto;
	}

	.issue-num {
		font-size: 0.75rem;
		font-weight: 600;
		letter-spacing: 0.08em;
	}

	.issue-text {
		font-size: 0.75rem;
		line-height: 1.35;
		color: var(--color-ink-2);
	}

	@media (max-width: 899px) {
		.grid-cover {
			grid-template-columns: minmax(0, 1fr);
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
		.issue {
			grid-column: 1;
			grid-row: auto;
			margin-top: 2.5rem;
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
