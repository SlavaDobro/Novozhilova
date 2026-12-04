<script lang="ts">
	const faq = [
		{
			q: 'У меня отраслевая 1С. Вы с такой работаете?',
			a: 'Да. Отраслевые решения построены на базе типовых конфигураций, и механизмы отчётов в них похожи. Перед началом смотрю, что именно есть в вашей версии.'
		},
		{
			q: 'Обязательно ли привлекать программиста?',
			a: 'Часто нет: многое настраивается средствами самой программы. Если без доработки не обойтись, напишу техническое задание, а по желанию возьму на себя и общение с программистом.'
		},
		{
			q: 'Можно сделать отчёт в нескольких вариантах?',
			a: 'Да. Обычно делаю короткую версию для собственника и подробную для финансиста или бухгалтера. Можно добавить разрезы по направлениям, проектам или точкам продаж.'
		},
		{
			q: 'У нас бардак в справочниках. С этого и начнём?',
			a: 'Именно с этого. Наведу порядок в номенклатуре, статьях доходов и расходов и статьях движения денег, иначе отчёты не будут сходиться.'
		},
		{
			q: 'Сколько стоит работа?',
			a: 'Зависит от конфигурации, объёма данных и того, какие отчёты нужны. Расскажите о задаче, и я назову стоимость. Общение с программистом оплачивается отдельно.'
		}
	];
</script>

<section id="faq" class="py-20 lg:py-32">
	<div class="wrap grid gap-10 lg:grid-cols-12">
		<h2 class="h2 lg:col-span-4">Частые вопросы</h2>
		<div class="lg:col-span-8">
			{#each faq as f}
				<details class="qa">
					<summary>
						<span>{f.q}</span>
						<span class="pm" aria-hidden="true"></span>
					</summary>
					<p class="pb-6 pr-10 text-ink-2">{f.a}</p>
				</details>
			{/each}
		</div>
	</div>
</section>

<style>
	.qa {
		border-top: 1px solid var(--color-line);
	}

	.qa:last-child {
		border-bottom: 1px solid var(--color-line);
	}

	summary {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 1.5rem;
		min-height: 4.25rem;
		padding: 1rem 0;
		cursor: pointer;
		list-style: none;
		font-size: clamp(1.05rem, 1rem + 0.35vw, 1.25rem);
		font-weight: 500;
		line-height: 1.35;
	}

	summary::-webkit-details-marker {
		display: none;
	}

	.pm {
		position: relative;
		flex-shrink: 0;
		width: 2rem;
		height: 2rem;
		border-radius: 999px;
		border: 1px solid var(--color-line);
		transition: border-color 150ms ease-out;
	}

	.pm::before,
	.pm::after {
		content: '';
		position: absolute;
		left: 50%;
		top: 50%;
		width: 10px;
		height: 1.5px;
		margin: -0.75px 0 0 -5px;
		background: var(--color-ink);
		transition: rotate 200ms cubic-bezier(0.2, 0, 0, 1);
	}

	.pm::after {
		rotate: 90deg;
	}

	details[open] .pm::after {
		rotate: 0deg;
	}

	@media (hover: hover) {
		summary:hover .pm {
			border-color: var(--color-ink);
		}
	}

	.qa::details-content {
		block-size: 0;
		overflow-y: clip;
		transition-property: block-size, content-visibility;
		transition-duration: 250ms;
		transition-timing-function: cubic-bezier(0.2, 0, 0, 1);
		transition-behavior: allow-discrete;
	}

	.qa[open]::details-content {
		block-size: auto;
	}

	@supports (interpolate-size: allow-keywords) {
		.qa {
			interpolate-size: allow-keywords;
		}
	}
</style>
