<script lang="ts">
	import { asset } from '$app/paths';
	import { contacts } from '#lib/site.js';
</script>

<section id="contact" class="grain on-dark bg-night text-white">
	<div class="wrap grid gap-14 py-24 lg:grid-cols-12 lg:items-center lg:gap-12 lg:py-36">
		<div class="lg:col-span-7">
			<h2 class="display text-[clamp(2.9rem,1.6rem+4.6vw,5.75rem)]">Расскажите, какая у&nbsp;вас&nbsp;1С</h2>
			<p class="mt-7 max-w-[30rem] text-[1.0625rem] leading-relaxed text-white/72 lg:text-[1.15rem]">
				И&nbsp;что хотите видеть в&nbsp;отчётах. Посмотрю задачу и&nbsp;отвечу, что можно настроить своими
				силами, а&nbsp;где понадобится программист.
			</p>

			<div class="mt-10 flex flex-wrap gap-3">
				<a class="btn btn-primary" href={contacts.telegram} target="_blank" rel="noopener">Написать в Telegram</a>
				<a class="btn btn-line-dark" href={contacts.whatsapp} target="_blank" rel="noopener">WhatsApp</a>
			</div>

			<dl class="mt-14 grid gap-8 sm:grid-cols-2">
				<div class="border-t border-champagne/35 pt-4">
					<dt class="text-[0.8rem] text-champagne">Телефон</dt>
					<dd class="serif mt-1 text-[1.75rem]"><a class="ul num" href={contacts.phoneHref}>{contacts.phoneLabel}</a></dd>
				</div>
				<div class="border-t border-champagne/35 pt-4">
					<dt class="text-[0.8rem] text-champagne">Почта</dt>
					<dd class="serif mt-1 text-[1.75rem]"><a class="ul" href="mailto:{contacts.email}">{contacts.email}</a></dd>
				</div>
			</dl>
		</div>

		<div class="lg:col-span-5">
			<img
				class="w-full rounded-[3px] object-cover"
				style="aspect-ratio: 4 / 5; object-position: 50% 15%"
				src={asset('img/marina-arms-720.webp')}
				srcset="{asset('img/marina-arms-720.webp')} 720w, {asset('img/marina-arms-1400.webp')} 1400w"
				sizes="(min-width: 1024px) 34vw, 100vw"
				alt="Марина Новожилова в тёмном пиджаке"
				width="720"
				height="1080"
				loading="lazy"
			/>
		</div>
	</div>

	<footer class="border-t border-white/10">
		<div class="wrap flex flex-col gap-2 py-7 text-sm text-white/55 sm:flex-row sm:justify-between">
			<p>© {new Date().getFullYear()} Марина Новожилова</p>
			<p>Управленческая отчётность в 1С</p>
		</div>
	</footer>
</section>

<style>
	.ul {
		text-decoration: underline;
		text-decoration-color: rgb(255 255 255 / 0.25);
		text-underline-offset: 0.22em;
		text-decoration-thickness: 1px;
		transition: text-decoration-color 150ms ease-out;
	}

	@media (hover: hover) {
		.ul:hover {
			text-decoration-color: currentColor;
		}
	}
</style>
