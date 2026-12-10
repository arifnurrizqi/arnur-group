import { writeFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
import tailwindcss from '@tailwindcss/vite';
import { build } from 'vite';

const result = await build({
    root: fileURLToPath(new URL('.', import.meta.url)),
    configFile: false,
    plugins: [tailwindcss()],
    build: {
        write: false,
        cssCodeSplit: true,
        lib: {
            entry: fileURLToPath(new URL('./tailwind.css', import.meta.url)),
            formats: ['es'],
            cssFileName: 'site',
        },
    },
});

const outputs = Array.isArray(result) ? result : [result];
const css = outputs.flatMap(({ output }) => output)
    .find((file) => file.type === 'asset' && file.fileName.endsWith('.css'));

if (!css) {
    throw new Error('Vite did not emit site.css');
}

await writeFile(new URL('./assets/site.css', import.meta.url), css.source);
