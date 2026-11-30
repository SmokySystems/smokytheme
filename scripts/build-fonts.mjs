// Copies the upright woff2 files of the bundled fonts out of the fontsource
// packages and writes inc/fonts-data.json. Output is committed; this only runs
// when the font list changes. All bundled fonts are licensed under the SIL OFL.
import { copyFileSync, existsSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const fonts = [
	// slug, name, type, package kind, static weights (static only)
	['roboto', 'Roboto', 'sans', 'variable'],
	['open-sans', 'Open Sans', 'sans', 'variable'],
	['montserrat', 'Montserrat', 'sans', 'variable'],
	['lato', 'Lato', 'sans', 'static', [400, 700]],
	['poppins', 'Poppins', 'sans', 'static', [400, 500, 600, 700]],
	['inter', 'Inter', 'sans', 'variable'],
	['google-sans', 'Google Sans', 'sans', 'variable'],
	['noto-sans', 'Noto Sans', 'sans', 'variable'],
	['oswald', 'Oswald', 'sans', 'variable'],
	['raleway', 'Raleway', 'sans', 'variable'],
	['rubik', 'Rubik', 'sans', 'variable'],
	['lora', 'Lora', 'serif', 'variable'],
	['merriweather', 'Merriweather', 'serif', 'variable'],
	['playfair-display', 'Playfair Display', 'serif', 'variable'],
	['noto-serif', 'Noto Serif', 'serif', 'variable'],
];

const outDir = 'assets/fonts';
rmSync(outDir, { recursive: true, force: true });
mkdirSync(outDir, { recursive: true });

const blocks = (css) => css.match(/@font-face\s*\{[^}]*\}/g) ?? [];
const field = (block, re) => (block.match(re) ?? [])[1];

const data = {};
let total = 0;

for (const [slug, name, type, kind, weights] of fonts) {
	const pkg = join('node_modules', kind === 'variable' ? '@fontsource-variable' : '@fontsource', slug);
	if (!existsSync(pkg)) throw new Error(`Missing package for ${slug}`);
	mkdirSync(join(outDir, slug), { recursive: true });
	copyFileSync(join(pkg, 'LICENSE'), join(outDir, slug, 'LICENSE.txt'));

	const faces = [];
	const sources = kind === 'variable' ? [['wght.css', null]] : weights.map((w) => [`${w}.css`, w]);

	for (const [cssFile, staticWeight] of sources) {
		for (const block of blocks(readFileSync(join(pkg, cssFile), 'utf8'))) {
			const src = field(block, /url\(\.\/files\/([^)]+\.woff2)\)/);
			const range = field(block, /unicode-range:\s*([^;]+);/);
			const weight = field(block, /font-weight:\s*([^;]+);/);
			if (!src || !range || /italic/.test(block) || /font-style:\s*italic/.test(block)) continue;

			const subset = src.replace(new RegExp(`^${slug}-`), '').replace(/-(wght|\d+)-normal\.woff2$/, '');
			const file = staticWeight ? `${subset}-${staticWeight}.woff2` : `${subset}.woff2`;
			copyFileSync(join(pkg, 'files', src), join(outDir, slug, file));
			total += readFileSync(join(outDir, slug, file)).length;
			faces.push({ subset, weight: staticWeight ? String(staticWeight) : weight.trim(), file: `${slug}/${file}`, range: range.trim() });
		}
	}
	data[slug] = { name, type, variable: kind === 'variable', faces };
}

writeFileSync('inc/fonts-data.json', JSON.stringify(data, null, '\t') + '\n');
console.log(`fonts: ${Object.keys(data).length}, woff2 total: ${(total / 1024 / 1024).toFixed(2)} MB`);
