import { readFile, writeFile } from 'node:fs/promises';
import { deflateSync, inflateSync } from 'node:zlib';

// Wrap the existing TrueType tables in WOFF without changing their contents.
const directory = new URL('../public/assets/fonts/Oswald/static/', import.meta.url);
function checksum(bytes) {
  let sum = 0;
  for (let i = 0; i < bytes.length; i += 4) {
    const word = ((bytes[i] || 0) << 24) | ((bytes[i + 1] || 0) << 16)
      | ((bytes[i + 2] || 0) << 8) | (bytes[i + 3] || 0);
    sum = (sum + (word >>> 0)) >>> 0;
  }
  return sum;
}
for (const weight of ['ExtraLight', 'Light', 'Regular', 'Medium', 'SemiBold', 'Bold']) {
  const font = await readFile(new URL(`Oswald-${weight}.ttf`, directory));
  const count = font.readUInt16BE(4);
  const tables = [];
  let sfntOffset = 12 + count * 16;
  for (let i = 0; i < count; i++) {
    const entry = 12 + i * 16;
    const tag = font.subarray(entry, entry + 4);
    const start = font.readUInt32BE(entry + 8);
    const length = font.readUInt32BE(entry + 12);
    const raw = Buffer.from(font.subarray(start, start + length));
    if (tag.toString('ascii') === 'head') raw.writeUInt32BE(0, 8);
    tables.push({ tag, checksum: checksum(raw), raw, sfntOffset });
    sfntOffset += (length + 3) & ~3;
  }
  const sfnt = Buffer.alloc(sfntOffset);
  font.copy(sfnt, 0, 0, 12);
  tables.forEach((table, i) => {
    const entry = 12 + i * 16;
    table.tag.copy(sfnt, entry);
    sfnt.writeUInt32BE(table.checksum, entry + 4);
    sfnt.writeUInt32BE(table.sfntOffset, entry + 8);
    sfnt.writeUInt32BE(table.raw.length, entry + 12);
    table.raw.copy(sfnt, table.sfntOffset);
  });
  const head = tables.find(table => table.tag.toString('ascii') === 'head');
  if (!head) throw new Error('Missing font head table');
  const adjustment = (0xB1B0AFBA - checksum(sfnt)) >>> 0;
  head.raw.writeUInt32BE(adjustment, 8);
  sfnt.writeUInt32BE(adjustment, head.sfntOffset + 8);
  if (checksum(sfnt) !== 0xB1B0AFBA) throw new Error('Invalid reconstructed font checksum');
  let offset = 44 + count * 20;
  for (const table of tables) {
    const { raw } = table;
    const compressed = deflateSync(raw);
    const data = compressed.length < raw.length ? compressed : raw;
    if (data === compressed && !inflateSync(data).equals(raw)) throw new Error('Font round-trip failed');
    Object.assign(table, { length: raw.length, data, offset });
    offset += (data.length + 3) & ~3;
  }
  const woff = Buffer.alloc(offset);
  woff.write('wOFF', 0);
  woff.writeUInt32BE(font.readUInt32BE(0), 4);
  woff.writeUInt32BE(woff.length, 8);
  woff.writeUInt16BE(count, 12);
  woff.writeUInt32BE(sfnt.length, 16);
  woff.writeUInt16BE(1, 20);
  tables.forEach((table, i) => {
    const entry = 44 + i * 20;
    table.tag.copy(woff, entry);
    woff.writeUInt32BE(table.offset, entry + 4);
    woff.writeUInt32BE(table.data.length, entry + 8);
    woff.writeUInt32BE(table.length, entry + 12);
    woff.writeUInt32BE(table.checksum, entry + 16);
    table.data.copy(woff, table.offset);
  });
  await writeFile(new URL(`Oswald-${weight}.woff`, directory), woff);
  console.log(`${weight}: ${font.length} → ${woff.length} bytes`);
}
