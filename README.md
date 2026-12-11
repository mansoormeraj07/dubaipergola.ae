# Dubai Pergola website

The website for **Dubai Pergola**, the pergola and outdoor-living brand of Eco Pergola Technical Services LLC.
A fast, framework-free PHP 8 site with a small admin CMS, built to run on any cPanel host.

- **Design:** original premium architectural design system (Instrument Serif + Inter, ink / sand / bronze palette), self-hosted fonts, no external scripts unless analytics is switched on.
- **Pages:** home, about, services hub, 13 published service pages, 2 location pages, systems comparison, projects + case studies, gallery with lightbox, Knowledge Centre with articles and a price guide, contact, quote, privacy, terms, HTML sitemap, custom 404/500.
- **CMS** (`/admin`): enquiries (status pipeline + CSV export), projects, articles (Markdown), media uploads with automatic WebP conversion.
- **SEO:** unique titles/descriptions, self-canonicals, JSON-LD graph (HomeAndConstructionBusiness, Service, FAQPage, BreadcrumbList, Article, CreativeWork), XML sitemap, robots.txt, IndexNow, clean keyword URLs mapped in [`seo/keyword-strategy.md`](seo/keyword-strategy.md).
- **Security:** CSRF, honeypot + timing trap, rate limiting, optional Cloudflare Turnstile, CSP and security headers, app code outside the web root, hashed admin password, prepared statements everywhere.
- **Automation:** CI tests on every PR, FTP deploy to cPanel on merge, image import workflow, hourly uptime check and weekly live SEO audit, cPanel cron scripts for backups and a daily enquiry digest.

## Repository layout

```
app/                 Application (deployed OUTSIDE public_html as ~/dubaipergola_app)
  config/            config.sample.php (copy to config.php on the server; never commit config.php)
  content/           site facts, services, locations, seed projects/articles, image manifest
  src/               router, SEO/schema, security, mailer, CMS
  views/             layout, partials, pages
  storage/           SQLite database, logs, sessions, backups (not in git)
public/              Web root (deployed as ~/public_html)
scripts/             asset import, brand assets, IndexNow, live audit, cron jobs
tests/run.php        end-to-end tests (422 checks)
docs/                deployment, access checklist, CMS guide, content sources, research
seo/                 keyword research, URL map, cross-domain strategy
```

## Run locally

```bash
DP_ENV=development DP_BASE_URL=http://127.0.0.1:8080 php -S 127.0.0.1:8080 -t public public/index.php
php tests/run.php
```

Development mode shows draft pages (with a banner) and sets `noindex` everywhere.

## Key documents

- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) — first-time cPanel setup and the GitHub Actions pipeline
- [docs/ACCESS-NEEDED.md](docs/ACCESS-NEEDED.md) — what the owner needs to provide
- [docs/CMS-GUIDE.md](docs/CMS-GUIDE.md) — using the admin area
- [docs/CONTENT-SOURCES.md](docs/CONTENT-SOURCES.md) — where every claim comes from, and what is held back
