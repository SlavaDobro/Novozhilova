<script lang="ts">
	import { asset } from '$app/paths';
	import LedgerAssemble from './LedgerAssemble.svelte';

	const lines = ['Цифры из 1С,', 'по которым', 'можно управлять', 'бизнесом'];
</script>

<section id="top" class="hero grain on-dark">
	<figure class="photo">
		<img
			src={asset('img/marina-hero-720.webp')}
			srcset="{asset('img/marina-hero-720.webp')} 720w, {asset('img/marina-hero-1400.webp')} 1400w"
			sizes="(min-width: 1024px) 42vw, 100vw"
			alt="Марина Новожилова в студии, в белой рубашке, пиджак на плече"
			width="1400"
			height="2099"
			fetchpriority="high"
		/>
	</figure>

	<div class="copy">
		<h1 class="title serif">
			{#each lines as line, i}
				<span class="line"><span class="inner" style="--i: {i}">{line}</span></span>
			{/each}
		</h1>

		<p class="intro lede">
			Настраиваю в&nbsp;вашей 1С движение денег, прибыли и&nbsp;убытки и&nbsp;управленческий баланс.
			Начинаю со&nbsp;справочников: пока статьи заведены как попало, отчёты между собой не&nbsp;сойдутся.
		</p>

		<div class="intro mt-10 flex flex-wrap gap-3" style="--d: 120ms">
			<a href="#contact" class="btn btn-primary">Обсудить задачу</a>
			<a href="#reports" class="btn btn-line-dark">Посмотреть отчёты</a>
		</div>

		<dl class="facts intro" style="--d: 240ms">
			<div><dt>Отчёты</dt><dd>ДДС, ОПиУ, баланс</dd></div>
			<div><dt>Конфигурации</dt><dd>УНФ, УТ, КА, ERP, отраслевые</dd></div>
			<div><dt>Версии</dt><dd>для собственника и&nbsp;финансиста</dd></div>
			<div><dt>Доработки</dt><dd>ТЗ для программиста 1С</dd></div>
		</dl>
	</div>

	<div class="card">
		<LedgerAssemble />
	</div>
</section>

<style>
	.hero {
		position: relative;
		display: flex;
		flex-direction: column;
		background: var(--color-night);
		color: #fff;
		padding-top: 7.5rem;
		padding-bottom: 4.5rem;
		overflow-x: clip;
	}

	.copy {
		order: 1;
		padding-inline: 1.25rem;
	}

	@media (min-width: 640px) {
		.copy {
			padding-inline: 2rem;
		}
	}

	/* --- заголовок: строки выезжают из-под маски --- */
	.title {
		font-weight: 500;
		/* самая широкая строка «можно управлять» = 6.82em, размер считаем от ширины колонки */
		font-size: min(4rem, calc((100vw - 2.5rem) * 0.142));
		line-height: 0.96;
		letter-spacing: -0.012em;
		color: #fff;
	}

	.line {
		display: block;
		overflow: hidden;
		padding-bottom: 0.1em;
		margin-bottom: -0.1em;
	}

	.inner {
		display: block;
		white-space: nowrap;
		animation: line-up 1100ms var(--ease-cinema) both;
		animation-delay: calc(200ms + var(--i) * 90ms);
	}

	@keyframes line-up {
		from {
			translate: 0 108%;
		}
	}

	.lede {
		margin-top: 2rem;
		max-width: 31rem;
		font-size: clamp(1.0625rem, 1rem + 0.25vw, 1.15rem);
		line-height: 1.65;
		color: rgb(255 255 255 / 0.74);
	}

	.intro {
		animation: fade-in 900ms var(--ease-out-soft) both;
		animation-delay: calc(700ms + var(--d, 0ms));
	}

	@keyframes fade-in {
		from {
			opacity: 0;
			translate: 0 10px;
		}
	}

	/* --- факты: тонкие линии шампанского --- */
	.facts {
		display: grid;
		grid-template-columns: 1fr 1fr;
		gap: 1.5rem 1.75rem;
		max-width: 34rem;
		margin-top: 3.5rem;
	}

	.facts > div {
		padding-top: 0.85rem;
		border-top: 1px solid rgb(203 181 140 / 0.35);
	}

	.facts dt {
		font-size: 0.8rem;
		color: var(--color-champagne);
		letter-spacing: 0.02em;
	}

	.facts dd {
		margin-top: 0.25rem;
		font-size: 0.95rem;
		line-height: 1.4;
		color: rgb(255 255 255 / 0.88);
	}

	/* --- фото --- */
	.photo {
		order: 2;
		position: relative;
		margin: 3.5rem 0 0;
		aspect-ratio: 4 / 4.6;
		overflow: hidden;
		background: #e9eaec;
		animation: wipe 1500ms var(--ease-cinema) 150ms both;
	}

	.photo img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		object-position: 50% 10%;
		animation: settle 2200ms var(--ease-out-soft) 150ms both;
	}

	@keyframes wipe {
		from {
			clip-path: inset(0 0 100% 0);
		}
		to {
			clip-path: inset(0 0 0 0);
		}
	}

	@keyframes settle {
		from {
			scale: 1.08;
		}
	}

	.card {
		order: 3;
		position: relative;
		z-index: 2;
		margin: -9rem 1rem 0;
		animation: fade-in 900ms var(--ease-out-soft) 900ms both;
	}

	@media (min-width: 640px) {
		.card {
			width: 27rem;
			margin: -16rem 2rem 0 auto;
		}
	}

	/* --- ПК: разделённый экран, документ лежит на стыке тёмной и светлой половин ---
	   --seam: где начинается фото; --left: левый край контента, как у .wrap */
	@media (min-width: 1024px) {
		.hero {
			--seam: 62vw;
			--card: 24rem;
			--left: 2rem;
			display: block;
			min-height: max(100svh, 860px);
			padding-top: 10rem;
			padding-bottom: 6rem;
		}

		.photo {
			position: absolute;
			inset: 5rem 0 0 var(--seam);
			margin: 0;
			aspect-ratio: auto;
		}

		.photo img {
			object-position: 50% 0%;
		}

		.copy {
			--cw: calc(var(--seam) - var(--card) + 10rem - 3rem - var(--left));
			width: var(--cw);
			margin-left: var(--left);
			padding: 0;
		}

		.title {
			font-size: min(4.9rem, calc(var(--cw) * 0.142));
		}

		.card {
			position: absolute;
			top: 8.5rem;
			left: calc(var(--seam) - var(--card) + 10rem);
			width: var(--card);
			margin: 0;
		}
	}

	@media (min-width: 1280px) {
		.hero {
			--seam: 59vw;
			--card: 26rem;
			--left: max(3.5rem, calc((100vw - 84rem) / 2 + 3.5rem));
		}
		.card {
			left: calc(var(--seam) - var(--card) + 12rem);
		}
		.copy {
			--cw: calc(var(--seam) - var(--card) + 12rem - 3.5rem - var(--left));
		}
	}
</style>
