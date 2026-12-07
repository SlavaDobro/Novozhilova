<script lang="ts">
	import '@fontsource-variable/golos-text';
	import '@fontsource/yeseva-one/cyrillic-400.css';
	import '@fontsource/yeseva-one/latin-400.css';
	import '../app.css';
	import type { LayoutProps } from './$types';

	let { children }: LayoutProps = $props();
</script>

{@render children()}
