<script lang="ts">
	const faq = [
		{
			q: 'У меня отраслевая 1С. Вы с ней работаете?',
			a: 'Да. Отраслевые решения сделаны на основе типовых конфигураций, механизмы отчётов в них те же. Перед началом всё равно смотрю, что есть в вашей версии.'
		},
		{
			q: 'Без программиста можно обойтись?',
			a: 'Часто да: многое настраивается в самой программе. Если нужна доработка, напишу техническое задание. Общение с программистом могу взять на себя, это оплачивается отдельно.'
		},
		{
			q: 'Можно сделать несколько вариантов одного отчёта?',
			a: 'Да. Обычно это короткая версия для собственника и подробная для финансиста. Можно добавить разрез по направлениям, проектам или точкам продаж.'
		},
		{
			q: 'В справочниках хаос. С этого начнём?',
			a: 'С этого. Номенклатура, статьи доходов и расходов, статьи движения денег. Пока в них беспорядок, отчёты не сойдутся.'
		},
		{
			q: 'Сколько стоит работа?',
			a: 'Зависит от конфигурации, объёма данных и того, какие отчёты нужны. Опишите задачу, и я назову цену.'
		}
	];
</script>

<section id="faq" class="bg-porcelain py-24 lg:py-36">
	<div class="wrap grid gap-12 lg:grid-cols-12">
		<h2 class="display lg:col-span-4">Вопросы</h2>
		<div class="lg:col-span-8">
			{#each faq as f}
				<details class="qa">
					<summary>
						<span class="serif">{f.q}</span>
						<span class="pm" aria-hidden="true"></span>
					</summary>
					<p class="max-w-[40rem] pr-12 pb-7 text-ink-2">{f.a}</p>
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
		min-height: 5rem;
		padding: 1.1rem 0;
		cursor: pointer;
		list-style: none;
		font-size: clamp(1.4rem, 1.15rem + 0.9vw, 1.9rem);
		font-weight: 500;
		line-height: 1.2;
	}

	summary::-webkit-details-marker {
		display: none;
	}

	.pm {
		position: relative;
		flex-shrink: 0;
		width: 2.25rem;
		height: 2.25rem;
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
		width: 11px;
		height: 1.5px;
		margin: -0.75px 0 0 -5.5px;
		background: var(--color-ink);
		transition: rotate 250ms cubic-bezier(0.2, 0, 0, 1);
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
		transition-duration: 300ms;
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
