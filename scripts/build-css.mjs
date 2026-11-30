// Minifies assets/css/src/*.css into assets/css/dist/*.css.
// The theme prints the dist files inline, so they must be committed.
import { mkdirSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { transform } from 'lightningcss';

const src = 'assets/css/src';
const dist = 'assets/css/dist';

// Browser targets, encoded as major << 16.
const targets = { chrome: 100 << 16, firefox: 100 << 16, safari: 15 << 16 };

mkdirSync(dist, { recursive: true });

let total = 0;
for (const file of readdirSync(src).filter((name) => name.endsWith('.css'))) {
	const { code } = transform({
		filename: file,
		code: readFileSync(join(src, file)),
		minify: true,
		targets,
	});
	writeFileSync(join(dist, file), code);
	total += code.length;
	console.log(`${file}: ${code.length} bytes`);
}
console.log(`total: ${total} bytes`);
