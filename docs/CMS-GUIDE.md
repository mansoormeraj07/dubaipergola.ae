# Admin guide

Sign in at `https://<domain>/admin`.

## Enquiries
Every quote and contact form is saved here first, then emailed to `info@ecopergola.ae`. Move each one through **new → contacted → quoted → won / lost** (or **spam**). Phone numbers have a one-click WhatsApp link. *Export CSV* downloads everything for Excel.

## Projects
Add a project only with facts you can stand behind: title, area, year, type and a short description. Upload photos straight into the project (they are resized and converted to WebP). The first image is the cover. Tick **Featured** to show it on the home page (two are shown). Untick **Published** to hide it.

## Articles (Knowledge Centre)
Write in simple Markdown: `## Heading`, `- list item`, `**bold**`, `[link text](/pergolas/bioclimatic-pergola-dubai)`. Link each article to the most relevant service page. Leave it unpublished until it is ready. Avoid writing a second article on a topic an existing page already targets (see `seo/keyword-strategy.md`).

## Media
Upload photos with a descriptive name (e.g. *louvered pergola arabian ranches villa*) and alt text that says what the photo shows. Use the image key in projects and articles.

## Things edited in code, not in the admin
Service pages, location pages and business facts live in `app/content/`. Change them in GitHub (or ask a developer) so every change is reviewed and tested before it deploys. To publish a draft page, change `'draft' => true` to `false`.
