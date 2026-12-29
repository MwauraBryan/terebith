import { readFile, writeFile } from 'node:fs/promises';

// Reverse common UTF-8 bytes misread as Windows-1252, including repeated passes.
const western = new TextDecoder('windows-1252');
const utf8 = new TextDecoder('utf-8', { fatal: true });
const byteFor = new Map();
for (let byte = 0; byte < 256; byte++) {
  byteFor.set(western.decode(Uint8Array.of(byte)), byte);
}

function repair(text) {
  for (let pass = 0; pass < 5; pass++) {
    const chars = Array.from(text);
    let result = '';
    for (let i = 0; i < chars.length; i++) {
      const first = byteFor.get(chars[i]);
      const length = first >= 0xc2 && first <= 0xdf ? 2
        : first >= 0xe0 && first <= 0xef ? 3
        : first >= 0xf0 && first <= 0xf4 ? 4 : 0;
      if (length && i + length <= chars.length) {
        const bytes = chars.slice(i, i + length).map(char => byteFor.get(char));
        if (bytes.slice(1).every(byte => byte >= 0x80 && byte <= 0xbf)) {
          try {
            result += utf8.decode(Uint8Array.from(bytes));
            i += length - 1;
            continue;
          } catch {
            // Leave invalid byte sequences unchanged for review.
          }
        }
      }
      result += chars[i];
    }
    if (result === text) break;
    text = result;
  }
  return text;
}

function repairValue(value, stats) {
  if (typeof value === 'string') {
    const fixed = repair(value);
    if (fixed !== value) {
      stats.changed++;
      if (stats.examples.length < 3) stats.examples.push([value.slice(0, 90), fixed.slice(0, 90)]);
    }
    return fixed;
  }
  if (Array.isArray(value)) return value.map(item => repairValue(item, stats));
  if (value && typeof value === 'object') {
    return Object.fromEntries(Object.entries(value).map(([key, item]) => [key, repairValue(item, stats)]));
  }
  return value;
}

for (const path of ['content/tours.json', 'content/articles.json',
  'public/includes/data/tours.json', 'public/includes/data/articles.json']) {
  const original = JSON.parse(await readFile(path, 'utf8'));
  const stats = { changed: 0, examples: [] };
  const fixed = repairValue(original, stats);
  console.log(path, JSON.stringify(stats));
  if (process.argv.includes('--write') && stats.changed) {
    await writeFile(path, JSON.stringify(fixed, null, 2) + '\n', 'utf8');
  }
}
