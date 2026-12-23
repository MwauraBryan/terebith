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

Open `http://127.0.0.1:8000`. The PHP development server does not process Apache `.htaccess` rules; legacy `.html` URLs use redirect stubs, while production Apache deployments should enable `mod_rewrite` and allow `.htaccess` overrides.

## Email configuration

The SMTP contact handler requires these server environment variables:

- `TEREBINTH_CONTACT_EMAIL`
- `TEREBINTH_FROM_NAME`
- `SMTP_HOST`
- `SMTP_USERNAME`
- `SMTP_PASSWORD`
- `SMTP_FROM_EMAIL`

Do not commit real credentials. Configure these values in the hosting environment before enabling email delivery.
