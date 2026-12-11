# What the owner needs to provide

Everything else is built and tested. These items need someone with the accounts.

## To go live
- [ ] **Final domain**: `dubaipergola.ae` (repository name, current default) or `dubaipergola.com` (the brief). One line in `config.php`.
- [ ] **cPanel access** for the hosting account, or create the FTP deploy account yourself (see DEPLOYMENT.md step 3) and add the GitHub secrets.
- [ ] **A mailbox for website notifications** on the hosting domain (e.g. `website@dubaipergola.ae`) and its password, so enquiry emails to `info@ecopergola.ae` are delivered reliably.
- [ ] **DNS** pointing the domain at the hosting, and AutoSSL issued.

## To make the site stronger
- [ ] **Genuine pergola photographs** of completed projects (originals from the phone or camera are best). Only two pergola projects are published on the existing sites. Each case study needs: community/area, pergola type, approximate size, year and 4–10 photos. Upload them in `/admin/media` or send them over.
- [ ] **Confirm which service photos on ecopergola.ae are your own work.** Service images there may be stock or renders; until confirmed they are used only as illustrations, never captioned as projects.
- [ ] **Confirm services before these draft pages are published**: retractable pergolas, wooden/wood-effect pergolas, glass rooms, sliding glass doors, aluminium doors and windows, aluminium structures, and service in Ajman and Ras Al Khaimah.
- [ ] **Real customer reviews** (e.g. from Google Business Profile) if you want testimonials shown. None are published until real ones are supplied.
- [ ] **Warranty terms** if you want them stated. None are claimed today.
- [ ] **Google Search Console & Bing Webmaster** access (or add the verification tokens to `config.php`).
- [ ] **GA4 measurement ID** if analytics is wanted.
- [ ] **Exact map pin** for the Al Quoz workshop (schema currently uses the area centre).
- [ ] **Social profile URLs** for the schema `sameAs` list.
- [ ] Allow `ecopergola.ae` and `ecosmartline.com` in the Claude cloud environment's network settings, or run the *Import genuine images* GitHub workflow, to bring the photographs in.

## Security housekeeping found during research
- [ ] ecopergola.ae briefly ranked for a gambling term in September 2026 (see `docs/research/business-asset-inventory.md`). Check Search Console → Security Issues for that site and scan its server, because this site links to it.
