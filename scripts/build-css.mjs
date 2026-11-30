// Minifies assets/css/src/*.css into assets/css/dist/*.css.
// The theme prints the dist files inline, so they must be committed.
import { mkdirSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { transform } from 'lightningcss';

const src = 'assets/css/src';
const dist = 'assets/css/dist';

// Browser targets, encoded as major << 16.
const targets = { chrome: 100 << 16, firefox: 100 << 16, safari: 15 << 16 };

let total = 0;
// Components are printed inline on every page; blocks/* only load with their block.
for (const dir of ['', 'blocks']) {
	mkdirSync(join(dist, dir), { recursive: true });
	for (const file of readdirSync(join(src, dir)).filter((name) => name.endsWith('.css'))) {
		const { code } = transform({
			filename: file,
			code: readFileSync(join(src, dir, file)),
			minify: true,
			targets,
		});
		writeFileSync(join(dist, dir, file), code);
		total += code.length;
		console.log(`${join(dir, file)}: ${code.length} bytes`);
	}
}
console.log(`total: ${total} bytes`);
