<script lang="ts">
	import { contacts } from '#lib/site.js';
	import Coupon from './Coupon.svelte';
	import Credit from './Credit.svelte';
	const year = new Date().getFullYear();
</script>

<footer id="contact" class="contact on-red">
	<div class="wrap">
		<div class="top">
		<div class="left">
		<p class="rubric">Связаться</p>
		<h2 class="title serif">Расскажите, какая у&nbsp;вас 1С и&nbsp;что не&nbsp;сходится</h2>
		<p class="lead">Отвечу, можно&nbsp;ли это настроить и&nbsp;с&nbsp;чего начать.</p>

		<div class="actions">
			<a class="btn btn-white" href={contacts.telegram} target="_blank" rel="noopener">Написать в&nbsp;Telegram<span class="sr-only"> (в новой вкладке)</span></a>
			<a class="btn btn-outline-white" href={contacts.whatsapp} target="_blank" rel="noopener">Написать в&nbsp;WhatsApp<span class="sr-only"> (в новой вкладке)</span></a>
		</div>

		<dl class="direct">
			<div>
				<dt>Телефон</dt>
				<dd><a href={contacts.phoneHref} class="num">{contacts.phoneLabel}</a></dd>
			</div>
			<div>
				<dt>Почта</dt>
				<dd><a href="mailto:{contacts.email}">{contacts.email}</a></dd>
			</div>
			<div>
				<dt>Telegram</dt>
				<dd><a href={contacts.telegram} target="_blank" rel="noopener">{contacts.telegramLabel}<span class="sr-only"> (в новой вкладке)</span></a></dd>
			</div>
		</dl>
		</div>

		<Coupon />
		</div>

		<div class="base">
			<span class="sign serif" aria-hidden="true">Марина Finance</span>
			<Credit />
			<p>© {year} ИП&nbsp;Новожилова Марина Александровна. ОГРНИП&nbsp;324762700003117</p>
		</div>
	</div>
</footer>

<style>
	.contact {
		background: var(--color-red);
		color: #fff;
		padding-top: var(--space-section);
		padding-bottom: 2rem;
	}

	.top {
		display: grid;
		grid-template-columns: minmax(0, 1fr) minmax(20rem, 33rem);
		gap: 3rem clamp(2.5rem, 6vw, 6rem);
		align-items: start;
	}

	.title {
		margin-top: 1rem;
		font-size: clamp(2.5rem, 1.3rem + 3.6vw, 5.25rem);
		line-height: 1;
		letter-spacing: -0.01em;
		max-width: 15ch;
	}

	.lead {
		margin-top: 1.5rem;
	}

	.actions {
		display: flex;
		flex-wrap: wrap;
		gap: 0.75rem;
		margin-top: 2.25rem;
	}

	.direct {
		display: flex;
		flex-wrap: wrap;
		gap: 1.5rem clamp(2rem, 5vw, 4rem);
		margin: clamp(3rem, 6vw, 4.5rem) 0 0;
	}

	.direct dt {
		font-size: 0.875rem;
	}

	.direct dd {
		margin: 0;
		font-size: 1.125rem;
		font-weight: 500;
	}

	.direct a {
		display: inline-flex;
		align-items: center;
		min-height: 2.75rem;
		text-decoration: underline;
		text-decoration-color: rgb(255 255 255 / 0.45);
		text-underline-offset: 0.2em;
		transition: text-decoration-color 150ms ease-out;
	}

	@media (hover: hover) {
		.direct a:hover {
			text-decoration-color: #fff;
		}
	}

	.base {
		margin-top: clamp(4rem, 9vw, 7rem);
		padding-top: 1.25rem;
		border-top: 1px solid rgb(255 255 255 / 0.4);
		display: flex;
		align-items: center;
		gap: 1rem clamp(2rem, 4vw, 4rem);
		flex-wrap: wrap;
		font-size: 0.875rem;
	}

	.sign {
		margin-right: auto;
		font-size: 1.75rem;
		line-height: 1;
	}

	@media (max-width: 1023px) {
		.top {
			grid-template-columns: minmax(0, 1fr);
		}
		.top > :global(.coupon) {
			max-width: 34rem;
			margin-inline: 0.5rem;
		}
	}

	@media (max-width: 639px) {
		.direct {
			flex-direction: column;
			gap: 0.75rem;
		}
		.actions .btn {
			width: 100%;
		}
	}
</style>
