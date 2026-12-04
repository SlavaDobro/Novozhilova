<script lang="ts">
	import { asset } from '$app/paths';
</script>

<figure class="band">
	<img
		src={asset('img/marina-window-1400.webp')}
		srcset="{asset('img/marina-window-720.webp')} 720w, {asset('img/marina-window-1400.webp')} 1400w"
		sizes="100vw"
		alt="Марина Новожилова в красном платье у окна"
		width="1400"
		height="933"
		loading="lazy"
	/>
</figure>

<style>
	.band {
		position: relative;
		margin: 0;
		height: 62svh;
		min-height: 22rem;
		overflow: hidden;
		background: #d9d6d2;
	}

	@media (min-width: 1024px) {
		.band {
			height: 86svh;
			max-height: 56rem;
		}
	}

	.band img {
		position: absolute;
		inset: -8% 0;
		width: 100%;
		height: 116%;
		object-fit: cover;
		object-position: 50% 45%;
	}

	/* лёгкий параллакс на CSS scroll-timeline; там, где его нет, кадр просто стоит */
	@supports (animation-timeline: view()) {
		@media (prefers-reduced-motion: no-preference) {
			.band img {
				animation: drift linear both;
				animation-timeline: view();
			}
		}
	}

	@keyframes drift {
		from {
			translate: 0 -6%;
		}
		to {
			translate: 0 6%;
		}
	}
</style>
