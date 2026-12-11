# Deployment (cPanel)

## How it is laid out on the server

```
/home/<user>/
├── public_html/          ← contents of public/
└── dubaipergola_app/     ← contents of app/ plus scripts/
    ├── config/config.php ← created once by hand, never overwritten by deploys
    └── storage/          ← database, logs, sessions, backups (never overwritten)
```

`public/index.php` finds the app automatically in `../dubaipergola_app` (or `../app`, or the `DP_APP_DIR` environment variable).

## First-time setup (about 20 minutes)

1. **PHP version:** cPanel → *MultiPHP Manager* → set the domain to **PHP 8.1 or newer**. In *Select PHP Version → Extensions* make sure `pdo_sqlite`, `gd`, `curl`, `mbstring` and `fileinfo` are enabled.
2. **SSL:** cPanel → *SSL/TLS Status* → run AutoSSL for the domain (and `www`).
3. **FTP account for deploys:** cPanel → *FTP Accounts* → create e.g. `deploy@dubaipergola.ae` with directory `/home/<user>` (the account root, not public_html).
4. **GitHub secrets** (repo → Settings → Secrets and variables → Actions):
   - Secrets: `FTP_SERVER` (e.g. `ftp.dubaipergola.ae`), `FTP_USERNAME`, `FTP_PASSWORD`, optional `FTP_PORT`, `SITE_URL` (`https://dubaipergola.ae`), `INDEXNOW_KEY` (any 32-character hex string).
   - Variables: `DEPLOY_ENABLED` = `true`, `SITE_URL` = `https://dubaipergola.ae` (used by monitoring).
5. **First deploy:** Actions → *Deploy to cPanel* → *Run workflow* on the default branch (or merge a PR into it).
6. **Create the config:** cPanel → *File Manager* → `dubaipergola_app/config/` → copy `config.sample.php` to `config.php` and set:
   - `base_url` — the live domain (`https://dubaipergola.ae` or `.com`).
   - `admin.password_hash` — generate locally with `php scripts/make-password.php 'a-long-password'`.
   - `mail.from` — a mailbox that exists on this hosting (create `website@<domain>` in *Email Accounts*), and the `smtp` block with that mailbox's credentials (cPanel → Email Accounts → *Connect Devices* shows host and port; usually port 465 / ssl).
   - `health_token`, `indexnow_key` (same as the secret), optional `analytics.ga4_id`, `analytics.gsc_verification`, `analytics.bing_verification`, `turnstile` keys.
7. **Permissions:** `dubaipergola_app/storage` and its subfolders must be writable by PHP (755 is normal on cPanel with suPHP/LSAPI); `config.php` should be 600 or 640.
8. **Cron jobs** (cPanel → *Cron Jobs*):
   ```
   15 2 * * *  bash $HOME/dubaipergola_app/scripts/cron/backup.sh >/dev/null 2>&1
   0 7 * * *   php $HOME/dubaipergola_app/scripts/cron/daily-check.php >/dev/null 2>&1
   ```
9. **Check:** open `/health` (should say `"status":"ok"`), submit a test quote, and sign in at `/admin`.
10. **Search engines:** add the domain to Google Search Console and Bing Webmaster Tools, verify with the meta tokens from step 6, and submit `/sitemap.xml`.

## The pipeline

| Workflow | When | What |
|---|---|---|
| `ci.yml` | every PR and push to main | PHP lint on 8.1 and 8.3, 422 end-to-end checks |
| `deploy.yml` | push to the default branch (if `DEPLOY_ENABLED`) | tests → FTPS upload of `public/` and the app bundle → `/health` check → IndexNow ping |
| `import-images.yml` | manual | downloads the genuine photos in the image manifest, converts to WebP, opens a PR |
| `monitor.yml` | hourly + Mondays | `/health` check, weekly live SEO audit; opens an issue on failure |

Deploys only send changed files (state files on the server), never touch `config.php`, `storage/` or uploaded images.

## Rolling back

Revert the commit on `main` (GitHub → the commit → *Revert*), which redeploys the previous code. Database backups are in `dubaipergola_app/storage/backups/`.

## Moving the domain (.ae ↔ .com)

Change `base_url` in `config.php`. Canonicals, sitemap, schema and Open Graph follow automatically. If the other domain is also registered, point it at the same account and add a 301 in `public/.htaccess`:

```
RewriteCond %{HTTP_HOST} ^(www\.)?dubaipergola\.com$ [NC]
RewriteRule ^ https://dubaipergola.ae%{REQUEST_URI} [L,R=301]
```
