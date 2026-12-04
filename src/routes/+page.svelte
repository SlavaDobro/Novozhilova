<script lang="ts">
	import { asset } from '$app/paths';
	import Header from '#lib/components/Header.svelte';
	import Hero from '#lib/components/Hero.svelte';
	import Reports from '#lib/components/Reports.svelte';
	import Systems from '#lib/components/Systems.svelte';
	import Directories from '#lib/components/Directories.svelte';
	import Programmer from '#lib/components/Programmer.svelte';
	import Process from '#lib/components/Process.svelte';
	import About from '#lib/components/About.svelte';
	import Faq from '#lib/components/Faq.svelte';
	import Contact from '#lib/components/Contact.svelte';
</script>

<svelte:head>
	<title>Марина Новожилова — управленческая отчётность в 1С</title>
	<meta
		name="description"
		content="Настройка ДДС, отчёта о прибылях и убытках и управленческого баланса в любой 1С: УНФ, УТ, КА, ERP и отраслевых решениях. Справочники под управленческий учёт, ТЗ для программиста 1С."
	/>
	<meta property="og:title" content="Марина Новожилова — управленческая отчётность в 1С" />
	<meta property="og:description" content="ДДС, ОПиУ и управленческий баланс в вашей 1С. Справочники, версии отчётов, ТЗ для программиста." />
	<meta property="og:image" content={asset('img/marina-hero-1400.webp')} />
	<meta property="og:locale" content="ru_RU" />
</svelte:head>

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-white">
	Перейти к содержанию
</a>

<Header />
<main id="main">
	<Hero />
	<Reports />
	<Systems />
	<Directories />
	<Programmer />
	<Process />
	<About />
	<Faq />
</main>
<Contact />
