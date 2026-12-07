<script lang="ts">
	import { asset } from '$app/paths';
	import Header from '#lib/components/Header.svelte';
	import Cover from '#lib/components/Cover.svelte';
	import Reports from '#lib/components/Reports.svelte';
	import Systems from '#lib/components/Systems.svelte';
	import Directories from '#lib/components/Directories.svelte';
	import Versions from '#lib/components/Versions.svelte';
	import Brief from '#lib/components/Brief.svelte';
	import Process from '#lib/components/Process.svelte';
	import About from '#lib/components/About.svelte';
	import Proof from '#lib/components/Proof.svelte';
	import Contact from '#lib/components/Contact.svelte';
</script>

<svelte:head>
	<title>Марина Новожилова: управленческий учёт в 1С</title>
	<meta
		name="description"
		content="Настройка отчётов ДДС, ОПиУ и управленческого баланса в 1С: УНФ, УТ, КА, ERP и отраслевые конфигурации. Справочники под управленческий учёт, версии отчётов, ТЗ для программиста 1С."
	/>
	<meta property="og:title" content="Марина Новожилова: управленческий учёт в 1С" />
	<meta property="og:description" content="ДДС, ОПиУ и управленческий баланс в вашей 1С. Справочники, версии отчётов, ТЗ для программиста." />
	<meta property="og:image" content={asset('img/marina-hero-1400.webp')} />
	<meta property="og:locale" content="ru_RU" />
	<meta name="theme-color" content="#cf2129" />
</svelte:head>

<a href="#main" class="skip">Перейти к содержанию</a>

<Header />
<main id="main">
	<Cover />
	<Reports />
	<Systems />
	<Directories />
	<Versions />
	<Brief />
	<Process />
	<About />
	<Proof />
</main>
<Contact />

<style>
	.skip {
		position: fixed;
		top: 0.75rem;
		left: 0.75rem;
		z-index: 60;
		padding: 0.6rem 1rem;
		border-radius: 999px;
		background: #fff;
		color: var(--color-ink);
		font-weight: 600;
		transform: translateY(-200%);
	}

	.skip:focus {
		transform: none;
	}
</style>
