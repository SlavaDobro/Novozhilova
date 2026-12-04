<script lang="ts">
	import { asset } from '$app/paths';
	import { contacts } from '#lib/site.js';
</script>

<section id="contact" class="bg-night text-white">
	<div class="wrap grid gap-10 py-20 lg:grid-cols-12 lg:items-center lg:gap-12 lg:py-28">
		<div class="lg:col-span-7">
			<h2 class="h2 max-w-[18ch]">Расскажите, какая у&nbsp;вас 1С и&nbsp;что хотите видеть в&nbsp;отчётах</h2>
			<p class="mt-6 max-w-[32rem] text-[1.0625rem] leading-relaxed text-white/75 lg:text-[1.15rem]">
				Напишите в&nbsp;мессенджер или позвоните. Посмотрю задачу и&nbsp;скажу, что можно настроить
				своими силами, а&nbsp;где понадобится программист.
			</p>

			<div class="mt-10 flex flex-wrap gap-3">
				<a class="btn btn-primary" href={contacts.telegram} target="_blank" rel="noopener">Написать в Telegram</a>
				<a class="btn btn-dark" href={contacts.whatsapp} target="_blank" rel="noopener">WhatsApp</a>
			</div>

			<dl class="mt-12 grid gap-6 sm:grid-cols-2">
				<div>
					<dt class="text-sm text-white/55">Телефон</dt>
					<dd class="mt-1 text-[1.25rem] font-medium"><a class="ul num" href={contacts.phoneHref}>{contacts.phoneLabel}</a></dd>
				</div>
				<div>
					<dt class="text-sm text-white/55">Почта</dt>
					<dd class="mt-1 text-[1.25rem] font-medium"><a class="ul" href="mailto:{contacts.email}">{contacts.email}</a></dd>
				</div>
			</dl>
		</div>

		<div class="lg:col-span-5">
			<img
				class="w-full rounded-[18px] object-cover"
				style="aspect-ratio: 4 / 5; object-position: 50% 15%"
				src={asset('img/marina-arms-720.webp')}
				srcset="{asset('img/marina-arms-720.webp')} 720w, {asset('img/marina-arms-1400.webp')} 1400w"
				sizes="(min-width: 1024px) 440px, 92vw"
				alt="Марина Новожилова"
				width="720"
				height="1080"
				loading="lazy"
			/>
		</div>
	</div>

	<footer class="border-t border-white/10">
		<div class="wrap flex flex-col gap-2 py-6 text-sm text-white/55 sm:flex-row sm:justify-between">
			<p>© {new Date().getFullYear()} Марина Новожилова</p>
			<p>Управленческая отчётность в 1С</p>
		</div>
	</footer>
</section>

<style>
	.btn-dark {
		border: 1px solid rgba(255, 255, 255, 0.25);
		color: #fff;
	}

	@media (hover: hover) {
		.btn-dark:hover {
			border-color: #fff;
		}
		.ul:hover {
			text-decoration-color: currentColor;
		}
	}

	.ul {
		text-decoration: underline;
		text-decoration-color: rgba(255, 255, 255, 0.3);
		text-underline-offset: 0.25em;
		text-decoration-thickness: 1px;
		transition: text-decoration-color 150ms ease-out;
	}
</style>
