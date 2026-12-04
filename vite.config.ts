import adapter from '@sveltejs/adapter-static';
import { sveltekit } from '@sveltejs/kit/vite';
import tailwindcss from '@tailwindcss/vite';
import { defineConfig } from 'vite';
import process from 'node:process';

export default defineConfig({
	// папка лежит в OneDrive: без polling Vite не замечает изменения файлов
	server: { watch: { usePolling: true, interval: 250 } },
	plugins: [
		tailwindcss(),
		sveltekit({
			compilerOptions: {
				runes: ({ filename }) =>
					filename.split(/[/\\]/).includes('node_modules') ? undefined : true
			},
			adapter: adapter(),
			// на GitHub Pages сайт живёт в /Novozhilova, BASE_PATH задаёт workflow
			paths: { base: (process.env.BASE_PATH ?? '') as '' | `/${string}` }
		})
	]
});
