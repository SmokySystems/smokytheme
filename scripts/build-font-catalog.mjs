// Writes inc/google-fonts.json: the list of Google Fonts the Customizer offers.
// Only family names, a category and the available weights are stored (no font
// files). Fonts under the Ubuntu Font License are left out on purpose.
import { readFileSync, writeFileSync } from 'node:fs';

const dir = 'node_modules/google-font-metadata/data/';
const fonts = JSON.parse(readFileSync(dir + 'google-fonts-v2.json', 'utf8'));
const licenses = JSON.parse(readFileSync(dir + 'licenses.json', 'utf8'));
const codes = { 'sans-serif': 's', serif: 'f', monospace: 'm', display: 'd', handwriting: 'h' };

const out = {};
let skipped = 0;
for (const [id, font] of Object.entries(fonts).sort((a, b) => a[1].family.localeCompare(b[1].family))) {
	const type = licenses[id]?.license?.type ?? '';
	if (/ubuntu/i.test(type) || !font.subsets.includes('latin') || !font.styles.includes('normal')) {
		skipped++;
		continue;
	}
	out[font.family] = [codes[font.category] ?? 's', font.weights];
}

writeFileSync('inc/google-fonts.json', JSON.stringify(out) + '\n');
console.log(`families: ${Object.keys(out).length}, skipped: ${skipped}`);
