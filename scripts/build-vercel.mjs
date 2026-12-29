import { cp, mkdir, rm } from 'node:fs/promises';
import { execFileSync } from 'node:child_process';

// Only publish static files. PHP is bundled with the Vercel function.
await rm('.vercel-static', { recursive: true, force: true });
await mkdir('.vercel-static', { recursive: true });
for (const path of ['assets', 'ajax', 'robots.txt']) {
  await cp(`public/${path}`, `.vercel-static/${path}`, { recursive: true });
}
execFileSync(process.execPath, ['scripts/generate-sitemap.mjs', '.vercel-static/sitemap.xml'], { stdio: 'inherit' });
execFileSync(process.execPath, ['node_modules/@tailwindcss/cli/dist/index.mjs', '-i', './public/assets/css/tailwind.css', '-o', './.vercel-static/assets/css/style.css', '--minify'], { stdio: 'inherit' });
