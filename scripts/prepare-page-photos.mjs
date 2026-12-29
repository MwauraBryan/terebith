import { readFile, writeFile, copyFile } from 'node:fs/promises';
import { spawnSync } from 'node:child_process';
import { join, resolve } from 'node:path';
import { tmpdir } from 'node:os';

// Run from the project root on Windows after changing the page photographs.
function run(command, args, input) {
  const result = spawnSync(command, args, { input, encoding: 'utf8' });
  if (result.status !== 0) throw new Error(result.stderr || result.stdout || String(result.error));
  return result.stdout;
}
const urls = new Set();
for (const page of ['about-us-1.php', 'contact-us-1.php']) {
  const source = await readFile('public/' + page, 'utf8');
  for (const match of source.matchAll(/<img[^>]*src="(assets\/images\/WhatsApp[^"]+)"/g)) urls.add(match[1]);
  for (const match of source.matchAll(/pagePhotoAttributes\('(assets\/images\/WhatsApp[^']+)'/g)) urls.add(match[1]);
}
const articles = JSON.parse(await readFile('content/articles.json', 'utf8'));
for (const article of articles) urls.add(article.image);
for (const name of [
  'assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.15.jpeg',
  'assets/images/WhatsApp%20Image%202026-11-12%20at%2013.26.16%20(4).jpeg'
]) urls.add(name);
const portraits = ['portrait1.jpeg', 'portrait2.jpeg', 'portrait3.jpeg'];
for (const name of ['restaurant.jpg', 'lodge.jpg', 'maasai_market.jpg', ...portraits]) {
  urls.add('assets/images/' + name);
}
// The sightseeing original is already WebP despite its .jpg extension.
await copyFile('public/assets/images/sights-to-see.jpg', 'public/assets/images/sights-to-see.webp');
const paths = [...urls];
const dimensions = JSON.parse(run('php', ['-r',
  '$paths=json_decode(stream_get_contents(STDIN),true); $out=[]; foreach($paths as $p){$s=getimagesize("public/".rawurldecode($p)); if(!$s) exit(1); $out[$p]=[$s[0],$s[1]];} echo json_encode($out);'
], JSON.stringify(paths)));
const compiler = join(process.env.WINDIR || 'C:/Windows', 'Microsoft.NET/Framework64/v4.0.30319/csc.exe');
const executable = join(tmpdir(), 'terebinth-prepare-page-photos.exe');
run(compiler, ['/nologo', '/reference:System.Drawing.dll', '/reference:System.Core.dll',
  '/out:' + executable, resolve('scripts/PrepareHomeImages.cs')]);
run(executable, ['--pages', resolve('.'), ...paths.map(p => resolve('public', decodeURIComponent(p)))]);
run(executable, ['--portraits', resolve('.'), ...portraits.map(p => resolve('public/assets/images', p))]);
await writeFile('public/includes/data/page-photo-dimensions.json', JSON.stringify(dimensions, null, 2) + '\n');
console.log('Prepared', paths.length, 'page photographs');
