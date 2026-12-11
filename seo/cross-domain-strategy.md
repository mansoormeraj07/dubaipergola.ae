# Cross-domain strategy: dubaipergola.ae, ecopergola.ae, ecosmartline.com

## The problem the data shows

All three domains already target the same pergola keywords:

- **ecopergola.ae** has a pergola hub plus 6 pergola sub-pages and 13 pergola guides. Its homepage title is "Pergola in Dubai | Aluminium & Glass Works". For UAE searches its **homepage** collects almost all pergola impressions (e.g. "pergola dubai" 2,654 UAE impressions on `/` vs 12–27 on each service page at positions 49–75). So ecopergola.ae is already cannibalising itself.
- **ecosmartline.com** has `/pergola-dubai` and `/louvered-pergola-dubai` and appears for "pergola dubai" at position ~55.
- **dubaipergola.ae** (new) has the exact-match domain for "dubai pergola" and is meant to be the strongest pergola site.

If all three chase "pergola dubai", they split links and relevance, and Google tends to show only one or two results per business. Google's spam policies also warn against multiple sites built to capture the same searches (doorway pages), so each site needs a distinct job and distinct content.

## Decided roles (Option A, phased handover)

**Decision:** Mansoor chose the phased handover on 11 Dec 2026. dubaipergola.ae owns all pergola keywords; ecopergola.ae moves to aluminium & glass once dubaipergola.ae ranks.

| Domain | Role | Owns |
|---|---|---|
| **dubaipergola.ae** | Pergola & outdoor-living specialist, consumer/villa-first | Every pergola term: head, types, design, installation, price, approvals, locations |
| **ecopergola.ae** | Eco Pergola Technical Services LLC corporate site: aluminium & glass contractor | Curtain walls, cladding, architectural metal works, doors & windows, skylights, handrails, glass partitions, louvers, shower enclosures, commercial/developer work, ISO credentials, careers |
| **ecosmartline.com** | Premium glazing systems | Glass rooms, minimal sliding, bifold, pivot, guillotine windows, balustrades, glass canopies |

### Phasing (protects current ecopergola.ae traffic)

1. **Launch** dubaipergola.ae. Change nothing on ecopergola.ae yet. Add dubaipergola.ae to Search Console + SEO Gets.
2. **When dubaipergola.ae pages are indexed and ranking** (check per cluster in Search Console; typically weeks to months), start moving ecopergola.ae:
   - Retitle the ecopergola.ae homepage to lead with aluminium & glass (e.g. "Aluminium & Glass Contractor Dubai | Eco Pergola"), keeping one pergola section that links to dubaipergola.ae.
   - Keep `/services/pergola-dubai` as a short overview that names Dubai Pergola as the group's pergola specialist and links there.
   - For each pergola sub-page and pergola guide, choose per URL: 301 to the matching dubaipergola.ae page (best when the content moves) or keep and link. Use the CSV's `ecopergola_ranking_url` column to see what each URL currently earns.
3. **ecosmartline.com:** its pergola pages rank ~55+, so there is little to lose. 301 `/pergola-dubai` and `/louvered-pergola-dubai` to dubaipergola.ae once live.

### Alternative considered and not chosen (Option B)
Keep ecopergola.ae on the head pergola terms, and point dubaipergola.ae at what ecopergola.ae doesn't win: design/inspiration, community and location pages, price and approval guides, case studies. Both sites keep some overlap on product types. This avoids touching the main site but caps dubaipergola.ae's potential on "pergola dubai".

## Linking rules

- **Few, contextual, honest links.** Link where a visitor actually needs the other site: a pergola-with-glass-sliding-walls page linking to ecosmartline.com glass rooms; a project credentials strip linking to ecopergola.ae for facades and curtain walls.
- **No sitewide footer link blocks with keyword anchors** between the three sites. Use brand anchors ("Eco Pergola", "Eco Smart Line") or plain descriptive anchors.
- **Disclose the relationship:** "Dubai Pergola is a brand of Eco Pergola Technical Services LLC" on About and in the footer. This is accurate and builds trust.
- Don't interlink every page to every page; aim for a handful of cross-domain links per site.

## Content uniqueness

- No copied paragraphs between the three domains. ecopergola.ae's 13 pergola guides must not be duplicated onto dubaipergola.ae. Either move them (301) or write new angles.
- Project photos may appear on more than one site, but with new filenames, new alt text and different write-ups.

## Local SEO and entity signals

- **Google Business Profile:** one profile per real, staffed location. All three brands share one Al Quoz address and phone, so do **not** create a second GBP for Dubai Pergola at that address (risk of suspension). Keep the existing profile; link its website field to whichever domain the business picks as primary for pergolas, or keep ecopergola.ae and add dubaipergola.ae as an appointment/product link.
- **Schema:** dubaipergola.ae uses `LocalBusiness` (HomeAndConstructionBusiness) with the same NAP, `parentOrganization` = Eco Pergola Technical Services LLC, and `sameAs` to the group's social profiles. ecopergola.ae's Organization lists `subOrganization` or `brand` = Dubai Pergola.
- **NAP consistency:** identical address, phone (+971 4 254 3457), WhatsApp (+971 55 339 9107) and hours on all three.
- **Citations:** list Dubai Pergola on yellowpages-uae.com, landscapers.ae, sio365.com and citysearch.ae, which already rank for supplier terms.

## Monitoring

- Weekly: Search Console query + page report for all three properties, filtered to "pergola". Flag any query where two of our domains both appear in the top 20.
- After each phase-2 change, compare clicks per cluster across domains for 4 weeks before the next move.

## Housekeeping found during research

- ecopergola.ae: gambling-spam ranking spike ("kiss8toto", position 2, 24–26 Sep 2026). Check Search Console Security Issues and the server. See `docs/research/business-asset-inventory.md`.
- ecosmartline.com: not set up in SEO Gets (brand summary, content groups missing).
- Domain: the brief says dubaipergola.com; the repository is dubaipergola.ae. These files assume **dubaipergola.ae**. If the live domain is .com, swap the host and nothing else changes.
