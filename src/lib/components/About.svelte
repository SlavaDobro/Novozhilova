<script lang="ts">
	import { asset } from '$app/paths';
	const principles = [
		{ t: 'Говорю на языке собственника', d: 'Объясняю, что показывает отчёт, без бухгалтерских терминов.' },
		{ t: 'Не ломаю то, что работает', d: 'Сначала разбираюсь, как устроен учёт сейчас, и меняю только нужное.' },
		{ t: 'Цифры должны сходиться', d: 'ДДС, ОПиУ и баланс проверяю друг с другом, а не по отдельности.' }
	];
</script>

<section id="about" class="bg-linen py-20 lg:py-32">
	<div class="wrap grid gap-12 lg:grid-cols-12 lg:gap-12">
		<div class="collage lg:col-span-6" aria-hidden="false">
			<img
				class="c1"
				src={asset('img/marina-chair-720.webp')}
				srcset="{asset('img/marina-chair-720.webp')} 720w, {asset('img/marina-chair-1400.webp')} 1400w"
				sizes="(min-width: 1024px) 380px, 62vw"
				alt="Марина Новожилова в светлой студии"
				width="720"
				height="1080"
				loading="lazy"
			/>
			<img
				class="c2"
				src={asset('img/marina-red-720.webp')}
				sizes="(min-width: 1024px) 240px, 38vw"
				alt="Марина Новожилова в красной блузке"
				width="720"
				height="1080"
				loading="lazy"
			/>
		</div>

		<div class="lg:col-span-6 lg:pt-6">
			<h2 class="h2">Меня зовут Марина Новожилова</h2>
			<div class="mt-6 max-w-[34rem] space-y-4 text-[1.0625rem] leading-relaxed text-ink-2 lg:text-[1.125rem]">
				<p>
					Я&nbsp;настраиваю управленческий учёт в&nbsp;1С для бизнеса, которому мало бухгалтерской
					отчётности. Собственнику нужно понимать, сколько он&nbsp;заработал, где деньги и&nbsp;что
					будет через месяц. Это можно увидеть в&nbsp;той&nbsp;1С, которая у&nbsp;вас уже есть.
				</p>
				<p>
					Работаю на&nbsp;стыке учёта и&nbsp;программы: понимаю, что должен показывать отчёт, и&nbsp;знаю,
					как добиться этого в&nbsp;конкретной конфигурации.
				</p>
			</div>

			<ul class="mt-10 grid gap-px overflow-hidden rounded-[14px] bg-ink/10">
				{#each principles as p}
					<li class="bg-linen py-4 sm:bg-[#efe8de] sm:px-5">
						<p class="font-semibold">{p.t}</p>
						<p class="mt-1 text-ink-2">{p.d}</p>
					</li>
				{/each}
			</ul>
		</div>
	</div>
</section>

<style>
	.collage {
		position: relative;
		padding-right: 22%;
		padding-bottom: 14%;
	}

	.collage img {
		display: block;
		border-radius: 16px;
		object-fit: cover;
	}

	.c1 {
		width: 100%;
		aspect-ratio: 4 / 5;
		object-position: 50% 20%;
	}

	.c2 {
		position: absolute;
		right: 0;
		bottom: 0;
		width: 42%;
		aspect-ratio: 3 / 4;
		object-position: 50% 10%;
		box-shadow: 0 0 0 6px var(--color-linen);
	}

	@media (min-width: 1024px) {
		.collage {
			max-width: 34rem;
		}
	}
</style>
