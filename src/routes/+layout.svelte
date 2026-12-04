<script lang="ts">
	import '@fontsource-variable/geologica';
	import '../app.css';
	import type { LayoutProps } from './$types';

	let { children }: LayoutProps = $props();
</script>

{@render children()}
