<script lang="ts">
	import { asset } from '$app/paths';
	import LedgerAssemble from './LedgerAssemble.svelte';
</script>

<section id="top" class="relative overflow-x-clip pt-6 pb-16 sm:pt-10 lg:pt-14 lg:pb-28">
	<div class="wrap grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-8">
		<div class="lg:col-span-6 lg:pt-10 xl:col-span-6">
			<h1 class="hero-title rise" style="--d: 0ms">
				Цифры из&nbsp;1С, по&nbsp;которым можно управлять бизнесом
			</h1>
			<p class="lead rise mt-6 max-w-[34rem]" style="--d: 100ms">
				Настраиваю управленческую отчётность в&nbsp;любой 1С: движение денег, прибыли и&nbsp;убытки,
				управленческий баланс. Навожу порядок в&nbsp;справочниках, чтобы отчёты сходились
				между&nbsp;собой.
			</p>
			<div class="rise mt-8 flex flex-wrap gap-3" style="--d: 200ms">
				<a href="#contact" class="btn btn-primary">Обсудить задачу</a>
				<a href="#reports" class="btn btn-ghost">Посмотреть отчёты</a>
			</div>

			<dl class="rise mt-12 grid max-w-[34rem] grid-cols-1 gap-px min-[360px]:grid-cols-3 overflow-hidden rounded-xl bg-line text-sm" style="--d: 300ms">
				<div class="bg-paper py-3 pr-3">
					<dt class="text-ink-3">Отчёты</dt>
					<dd class="mt-1 font-medium">ДДС, ОПиУ, баланс</dd>
				</div>
				<div class="bg-paper p-3">
					<dt class="text-ink-3">Конфигурации</dt>
					<dd class="mt-1 font-medium">УНФ, УТ, КА, ERP</dd>
				</div>
				<div class="bg-paper p-3">
					<dt class="text-ink-3">Доработки</dt>
					<dd class="mt-1 font-medium">ТЗ программисту</dd>
				</div>
			</dl>
		</div>

		<div class="relative lg:col-span-6">
			<div class="stage">
				<figure class="photo">
					<img
						src={asset('img/marina-hero-720.webp')}
						srcset="{asset('img/marina-hero-720.webp')} 720w, {asset('img/marina-hero-1400.webp')} 1400w"
						sizes="(min-width: 1024px) 400px, 92vw"
						alt="Марина Новожилова, специалист по управленческому учёту в 1С"
						width="1400"
						height="2099"
						fetchpriority="high"
					/>
				</figure>
				<div class="card">
					<LedgerAssemble />
				</div>
			</div>
		</div>
	</div>
</section>

<style>
	.hero-title {
		font-size: clamp(2.4rem, 1.5rem + 3vw, 3.9rem);
		line-height: 0.98;
		letter-spacing: -0.04em;
		font-weight: 620;
		max-width: 11em;
	}

	.stage {
		position: relative;
	}

	.photo {
		position: relative;
		margin: 0;
		overflow: hidden;
		border-radius: 18px;
		aspect-ratio: 4 / 4.4;
		background: #eceef1;
	}

	.photo img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		object-position: 50% 12%;
	}

	.card {
		position: relative;
		margin-top: -7rem;
		margin-inline: 0.5rem;
	}

	@media (min-width: 640px) {
		.photo {
			aspect-ratio: 4 / 3.6;
		}
		.card {
			max-width: 27rem;
			margin-top: -14rem;
			margin-left: 1.5rem;
		}
	}

	@media (min-width: 1024px) {
		.stage {
			min-height: 640px;
		}
		.photo {
			position: absolute;
			right: 0;
			top: 0;
			width: min(25rem, 66%);
			aspect-ratio: 2 / 3;
		}
		.photo img {
			object-position: 50% 0%;
		}
		.card {
			position: absolute;
			left: 0;
			top: 5.5rem;
			width: min(26.5rem, 72%);
			margin: 0;
		}
	}

	.rise {
		animation: rise 300ms cubic-bezier(0.2, 0, 0, 1) both;
		animation-delay: calc(var(--d) + 120ms);
	}

	@keyframes rise {
		from {
			opacity: 0;
			translate: 0 12px;
			filter: blur(4px);
		}
	}
</style>
