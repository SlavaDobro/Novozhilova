<script lang="ts">
	import { asset } from '$app/paths';
	import Header from '#lib/components/Header.svelte';
	import Hero from '#lib/components/Hero.svelte';
	import Reports from '#lib/components/Reports.svelte';
	import Systems from '#lib/components/Systems.svelte';
	import Directories from '#lib/components/Directories.svelte';
	import Programmer from '#lib/components/Programmer.svelte';
	import Process from '#lib/components/Process.svelte';
	import ImageBand from '#lib/components/ImageBand.svelte';
	import About from '#lib/components/About.svelte';
	import Faq from '#lib/components/Faq.svelte';
	import Contact from '#lib/components/Contact.svelte';
</script>

<svelte:head>
	<title>Управленческая отчётность в 1С | Марина Новожилова</title>
	<meta
		name="description"
		content="Настройка отчётов ДДС, ОПиУ и управленческого баланса в 1С: УНФ, УТ, КА, ERP и отраслевые конфигурации. Справочники под управленческий учёт, ТЗ для программиста 1С."
	/>
	<meta property="og:title" content="Управленческая отчётность в 1С | Марина Новожилова" />
	<meta property="og:description" content="ДДС, ОПиУ и управленческий баланс в вашей 1С. Справочники, версии отчётов, ТЗ для программиста." />
	<meta property="og:image" content={asset('img/marina-hero-1400.webp')} />
	<meta property="og:locale" content="ru_RU" />
	<meta name="theme-color" content="#0d1424" />
</svelte:head>

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-[3px] focus:bg-claret focus:px-4 focus:py-2 focus:text-white">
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
	<ImageBand />
	<About />
	<Faq />
</main>
<Contact />
