<script lang="ts">
	import { asset } from '$app/paths';
	import { onMount } from 'svelte';

	const principles = [
		{ t: 'Объясняю без бухгалтерских терминов', d: 'Если в отчёте есть строка, которую вы не понимаете, значит, я её плохо назвала.' },
		{ t: 'Не ломаю то, что работает', d: 'Сначала смотрю, как устроен учёт, и меняю только то, что мешает.' },
		{ t: 'Сверяю отчёты между собой', d: 'Остаток денег в балансе совпадает с ДДС, прибыль из ОПиУ попадает в капитал.' },
		{ t: 'Учитываю версию программы', d: 'Что есть в ERP, может отсутствовать в УНФ. Проверяю это до того, как что-то обещать.' }
	];

	let fig: HTMLElement;
	let shown = $state(false);

	onMount(() => {
		const io = new IntersectionObserver(
			(e) => {
				if (e.some((x) => x.isIntersecting)) {
					shown = true;
					io.disconnect();
				}
			},
			{ threshold: 0.25 }
		);
		io.observe(fig);
		return () => io.disconnect();
	});
</script>

<section id="about" class="bg-sheet py-24 lg:py-36">
	<div class="wrap grid gap-14 lg:grid-cols-12 lg:gap-14">
		<div class="holder lg:col-span-5" bind:this={fig}>
		<figure class="portrait" class:shown>
			<img
				src={asset('img/marina-chair-720.webp')}
				srcset="{asset('img/marina-chair-720.webp')} 720w, {asset('img/marina-chair-1400.webp')} 1400w"
				sizes="(min-width: 1024px) 36vw, 100vw"
				alt="Марина Новожилова в кресле, в белой блузке"
				width="720"
				height="1080"
				loading="lazy"
			/>
		</figure>
		</div>

		<div class="lg:col-span-7 lg:pt-4">
			<h2 class="display">Марина Новожилова</h2>
			<p class="serif mt-8 max-w-[34rem] text-[1.75rem] leading-[1.2] font-medium text-ink lg:text-[2.15rem]">
				Настраиваю 1С так, чтобы собственник сам понимал свои цифры.
			</p>
			<div class="mt-8 max-w-[34rem] space-y-4 text-ink-2 lg:text-[1.1rem]">
				<p>
					Бухгалтерская отчётность нужна налоговой. Собственнику нужны другие ответы: сколько заработали
					в&nbsp;прошлом месяце, где сейчас деньги, хватит ли их в&nbsp;следующем. Всё это можно получить
					из&nbsp;1С, которая у&nbsp;вас уже стоит.
				</p>
				<p>
					Я&nbsp;разбираюсь и&nbsp;в&nbsp;управленческом учёте, и&nbsp;в&nbsp;самой программе. Поэтому ещё до&nbsp;начала
					работы вижу, какой отчёт получится настроить, а&nbsp;какой придётся дорабатывать.
				</p>
			</div>

			<ul class="mt-12 grid gap-x-10 sm:grid-cols-2">
				{#each principles as p}
					<li class="border-t border-line py-5">
						<p class="font-[500]">{p.t}</p>
						<p class="mt-1.5 text-[0.96rem] text-ink-2">{p.d}</p>
					</li>
				{/each}
			</ul>
		</div>
	</div>
</section>

<style>
	.portrait {
		margin: 0;
		overflow: hidden;
		border-radius: 3px;
		aspect-ratio: 4 / 5;
		background: #e6e4e1;
		clip-path: inset(0 0 0 0);
	}

	.portrait img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		object-position: 50% 20%;
	}

	@media (min-width: 1024px) {
		.portrait {
			aspect-ratio: 3 / 4.1;
		}
		.holder {
			position: sticky;
			top: 7rem;
			align-self: start;
		}
	}

	@media (prefers-reduced-motion: no-preference) {
		.portrait {
			clip-path: inset(100% 0 0 0);
			transition: clip-path 1300ms var(--ease-cinema);
		}
		.portrait img {
			scale: 1.1;
			transition: scale 1800ms var(--ease-out-soft);
		}
		.portrait.shown {
			clip-path: inset(0 0 0 0);
		}
		.portrait.shown img {
			scale: 1;
		}
	}
</style>
