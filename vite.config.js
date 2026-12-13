import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import { resolve } from 'node:path';

export default defineConfig( {
	plugins: [ tailwindcss() ],
	build: {
		outDir: 'assets/dist',
		emptyOutDir: true,
		manifest: 'manifest.json',
		cssCodeSplit: true,
		rollupOptions: {
			input: {
				main: resolve( import.meta.dirname, 'src/js/main.js' ),
				editor: resolve( import.meta.dirname, 'src/css/editor.css' ),
			},
			output: {
				entryFileNames: 'assets/[name]-[hash].js',
				chunkFileNames: 'assets/[name]-[hash].js',
				assetFileNames: ( assetInfo ) => {
					const names = assetInfo.names || [];
					const isEditor = names.some( ( name ) => name.endsWith( 'editor.css' ) );

					return isEditor ? 'editor.css' : 'assets/[name]-[hash][extname]';
				},
			},
		},
	},
	server: {
		host: 'localhost',
		port: 5173,
		strictPort: true,
		cors: true,
	},
} );
