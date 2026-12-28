# Terebinth Safaris website

This repository contains the Terebinth Safaris website. The site uses PHP, static HTML templates, Tailwind CSS, and vanilla JavaScript.

## Project layout

- `public/` — website document root, PHP pages, assets, and Apache rewrite rules.
- `content-source/` — supplied company itinerary, blog, and policy documents.
- `template-reference/` — local vendor documentation and original template archive; intentionally excluded from Git.
- `package.json` — Tailwind CSS build tooling.

## Local development

Install the Node.js dependencies and start the Tailwind watcher:

```powershell
npm install
npm run dev
```

In another terminal, run the site with PHP:

```powershell
php -S 127.0.0.1:8000 -t public
```

If using Docker because PHP is not installed locally, mount the repository
root, not only `public/`; the public tour catalogue reads its JSON data from
the sibling `content/` directory:

```powershell
docker run --rm -p 127.0.0.1:8000:8000 -v "${PWD}:/workspace" -w /workspace php:8.4-cli-alpine php -S 0.0.0.0:8000 -t /workspace/public
```

Open `http://127.0.0.1:8000`. The PHP development server does not process Apache `.htaccess` rules; legacy `.html` URLs use redirect stubs, while production Apache deployments should enable `mod_rewrite` and allow `.htaccess` overrides.

## Vercel preview deployment

Import the repository into Vercel with the project root set to the repository
root. The included `vercel.json` selects the PHP community runtime and runs
`npm run build:vercel`. The build publishes static assets separately from the
PHP entry point. Existing Apache and local PHP entry points remain in place.

For a local build check, run `npm run build:vercel`. The generated
`.vercel-static/` directory is disposable and excluded from Git.

The selected `vercel-php` runtime is community-maintained and its repository
is archived. Vercel now documents a [container-based PHP option](https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker).
Treat this configuration as a preview until a Vercel deployment is verified.
PHP file sessions may not persist across serverless instances, so the contact
form needs a deployment-compatible session setup and an end-to-end test before
production use. Configure the email environment variables in the hosting
dashboard. Existing canonical URLs still point to the production domain.

## Email configuration

The SMTP contact handler requires these server environment variables:

- `TEREBINTH_CONTACT_EMAIL`
- `SMTP_HOST`
- `SMTP_USERNAME`
- `SMTP_PASSWORD`
- `SMTP_FROM_EMAIL`
- `SMTP_PORT` (optional; defaults to `587`)
- `TEREBINTH_FROM_NAME` (optional; defaults to `Terebinth Safaris`)

Do not commit real credentials. Configure these values in the hosting environment before enabling email delivery.

The contact form uses a session token and a honeypot field. For the planned launch reCAPTCHA check, configure both `RECAPTCHA_SITE_KEY` and `RECAPTCHA_SECRET_KEY`; the widget is shown only when both values are present. Contact email delivery and reCAPTCHA must be tested with the deployment's real configuration before launch.

## Search engine metadata

The shared page head in `public/includes/head.php` uses route-specific metadata
from `public/includes/seo.php`. Theme/demo pages and unreviewed blog layouts are
marked `noindex, follow`; the launch pages and tour detail routes have
canonical URLs and social preview metadata. `public/sitemap.xml` lists the home,
about, contact, FAQ, safari catalogue, and all 14 tour detail routes.

The canonical site origin is currently set to `https://terebinth-safaris.com`
based on the supplied business email domain. Confirm it matches the production
website hostname and HTTPS setup before launch; update `SEO_SITE_URL`, the
sitemap, and the sitemap URL in `public/robots.txt` together if it differs.
