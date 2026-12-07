<script lang="ts">
	import { facts } from '#lib/site.js';

	// блок появляется, только когда в site.ts есть кейсы или отзывы
	const show = facts.cases.length > 0 || facts.reviews.length > 0;
</script>

{#if show}
	<section id="proof" class="proof">
		<div class="wrap">
			<p class="rubric">Из практики</p>
			<h2 class="headline">Что получилось у&nbsp;клиентов</h2>

			{#if facts.cases.length}
				<div class="cases">
					{#each facts.cases as c (c.title)}
						<article>
							<h3 class="serif">{c.title}</h3>
							<p>{c.text}</p>
						</article>
					{/each}
				</div>
			{/if}

			{#if facts.reviews.length}
				<div class="reviews">
					{#each facts.reviews as r (r.name)}
						<figure>
							<blockquote class="serif">{r.text}</blockquote>
							<figcaption><b>{r.name}</b><span>{r.role}</span></figcaption>
						</figure>
					{/each}
				</div>
			{/if}
		</div>
	</section>
{/if}

<style>
	.proof {
		padding-block: clamp(5rem, 10vw, 9rem);
	}

	.cases,
	.reviews {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(min(100%, 20rem), 1fr));
		gap: 2.5rem clamp(1.5rem, 3.5vw, 3.5rem);
		margin-top: clamp(2.5rem, 5vw, 4rem);
	}

	article,
	figure {
		margin: 0;
		border-top: 1.5px solid var(--color-ink);
		padding-top: 1.25rem;
	}

	article h3 {
		font-size: clamp(1.5rem, 1.1rem + 1vw, 2rem);
		line-height: 1.12;
	}

	article p {
		margin-top: 0.75rem;
		color: var(--color-ink-2);
	}

	blockquote {
		margin: 0;
		font-size: clamp(1.375rem, 1.1rem + 0.8vw, 1.75rem);
		line-height: 1.25;
	}

	figcaption {
		margin-top: 1rem;
		display: flex;
		flex-direction: column;
	}

	figcaption span {
		color: var(--color-ink-2);
		font-size: 0.9375rem;
	}
</style>
