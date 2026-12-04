<script lang="ts">
	const chain = [
		{ who: 'Вы', what: 'говорите, какой отчёт нужен и зачем' },
		{ who: 'Я', what: 'перевожу задачу на язык программиста' },
		{ who: 'Программист 1С', what: 'дорабатывает программу по ТЗ' }
	];
</script>

<section id="programmer" class="bg-night py-20 text-white lg:py-32">
	<div class="wrap grid gap-14 lg:grid-cols-12 lg:gap-12">
		<div class="lg:col-span-6 lg:pr-6">
			<h2 class="h2">Если без доработки не&nbsp;обойтись, пишу ТЗ&nbsp;для программиста&nbsp;1С</h2>
			<p class="mt-6 max-w-[33rem] text-[1.0625rem] leading-relaxed text-white/75 lg:text-[1.15rem]">
				Бывает, что нужного отчёта в&nbsp;программе нет и&nbsp;настройками его не&nbsp;собрать. Тогда
				я&nbsp;описываю задачу так, чтобы программист понял её с&nbsp;первого раза: откуда брать
				данные, как должен выглядеть отчёт и&nbsp;как проверить, что он считает верно.
			</p>

			<ol class="chain mt-10">
				{#each chain as c, i}
					<li>
						<span class="n num" aria-hidden="true">{i + 1}</span>
						<span>
							<span class="block font-semibold">{c.who}</span>
							<span class="block text-white/70">{c.what}</span>
						</span>
					</li>
				{/each}
			</ol>

			<p class="mt-10 max-w-[33rem] rounded-xl bg-white/6 px-5 py-4 text-white/85 ring-1 ring-white/10">
				Могу взять на&nbsp;себя общение с&nbsp;программистом: объясню задачу, отвечу на&nbsp;его вопросы
				и&nbsp;проверю результат. Это отдельная услуга с&nbsp;отдельной оплатой.
			</p>
		</div>

		<div class="lg:col-span-6">
			<figure class="doc" aria-label="Пример технического задания">
				<div class="flex items-center justify-between gap-4 border-b border-line pb-4">
					<p class="text-[0.8rem] text-ink-3">Техническое задание, пример</p>
					<p class="num text-[0.8rem] text-ink-3">стр. 1 из 3</p>
				</div>
				<p class="mt-5 text-[1.35rem] leading-tight font-semibold tracking-[-0.02em] text-ink sm:text-[1.5rem]">
					Отчёт «Маржа по&nbsp;направлениям»
				</p>

				<dl class="mt-6 space-y-5 text-[0.93rem] text-ink-2">
					<div>
						<dt class="font-semibold text-ink">1. Зачем нужен</dt>
						<dd class="mt-1">Собственник раз в&nbsp;месяц видит маржу по&nbsp;каждому направлению и&nbsp;сравнивает с&nbsp;планом.</dd>
					</div>
					<div>
						<dt class="font-semibold text-ink">2. Откуда данные</dt>
						<dd class="mt-1">Выручка из&nbsp;документов реализации, себестоимость по&nbsp;данным партионного учёта.</dd>
					</div>
					<div>
						<dt class="font-semibold text-ink">3. Как выглядит</dt>
						<dd class="mt-1">
							<span class="mini">
								<span class="mh">Направление</span><span class="mh r">Выручка</span><span class="mh r">Маржа</span>
								<span>Опт</span><span class="r num">1 420 000</span><span class="r num">23%</span>
								<span>Розница</span><span class="r num">1 060 000</span><span class="r num">41%</span>
							</span>
						</dd>
					</div>
					<div>
						<dt class="font-semibold text-ink">4. Как проверить</dt>
						<dd class="mt-1">Итог выручки совпадает с&nbsp;ОПиУ за&nbsp;тот&nbsp;же период до&nbsp;рубля.</dd>
					</div>
				</dl>
			</figure>
		</div>
	</div>
</section>

<style>
	.chain {
		display: grid;
		gap: 1.25rem;
	}

	.chain li {
		display: flex;
		gap: 1rem;
		align-items: flex-start;
	}

	.n {
		display: grid;
		place-items: center;
		width: 2.25rem;
		height: 2.25rem;
		flex-shrink: 0;
		border-radius: 999px;
		border: 1px solid rgba(255, 255, 255, 0.25);
		font-size: 0.9rem;
		font-weight: 600;
	}

	.chain li:nth-child(2) .n {
		background: var(--color-signal);
		border-color: var(--color-signal);
	}

	.doc {
		margin: 0;
		padding: 1.5rem;
		border-radius: 14px;
		background: var(--color-sheet);
		color: var(--color-ink);
		box-shadow: 0 30px 80px -30px rgba(0, 0, 0, 0.6);
	}

	@media (min-width: 640px) {
		.doc {
			padding: 2.25rem;
		}
	}

	@media (min-width: 1024px) {
		.doc {
			rotate: 1.2deg;
			margin-top: 1rem;
		}
	}

	.mini {
		display: grid;
		grid-template-columns: 1fr auto auto;
		gap: 0;
		margin-top: 0.5rem;
		border-radius: 8px;
		overflow: hidden;
		border: 1px solid var(--color-line);
		font-size: 0.85rem;
	}

	.mini > span {
		padding: 0.45rem 0.7rem;
		border-top: 1px solid var(--color-line-2);
	}

	.mini .mh {
		border-top: 0;
		background: var(--color-group);
		color: var(--color-ink);
		font-weight: 500;
	}

	.mini .r {
		text-align: right;
	}
</style>
