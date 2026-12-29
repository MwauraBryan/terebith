import { readFile, writeFile } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../', import.meta.url));
const origin = 'https://terebinth-safaris.com';
const paths = ['/', '/about-us-1.php', '/tour-packages.php', '/faqs-1.php', '/contact-us-1.php', '/blog.php'];

for (const [catalog, route] of [['articles', 'blog-details'], ['tours', 'trip-details']]) {
  const entries = JSON.parse(await readFile(new URL(`../content/${catalog}.json`, import.meta.url), 'utf8'));
  const slugs = new Set();
  for (const { slug } of entries) {
    if (typeof slug !== 'string' || !/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(slug) || slugs.has(slug)) {
      throw new Error(`Invalid or duplicate ${catalog} slug: ${slug}`);
    }
    slugs.add(slug);
    paths.push(`/${route}.php?slug=${slug}`);
  }
}

const escapeXml = value => value.replaceAll('&', '&amp;').replaceAll('<', '&lt;');
const urls = paths.map(path => `    <url>\n        <loc>${escapeXml(origin + path)}</loc>\n    </url>`).join('\n');
const xml = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${urls}\n</urlset>\n`;
await writeFile(process.argv[2] || `${root}public/sitemap.xml`, xml);
