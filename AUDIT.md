# AUDIT — randoan.com (WordPress) → Laravel 12 rebuild

Audit date: 2026-11-29 · Source: live crawl of https://www.randoan.com
Raw evidence: `docs/audit/raw/` (16 pages) and `docs/audit/raw/articles/` (9 posts).
Supporting: `docs/audit/SITEMAP.md`, `docs/audit/ARTICLES-INVENTORY.md`.

---

## 0. Executive summary

| Area | Verdict |
|---|---|
| Security | **CRITICAL — active spam injection** (Polish online-casino content + randomized outbound links on every page and post). Site should be treated as compromised. |
| Content integrity | Wrong units (cm vs m), missing units, duplicated buoyancy figures, typos, placeholder text shipped to production. |
| Information architecture | 16 public pages (not 15); one orphan page (`/tentang-kami/`) absent from nav. |
| SEO | No `<h1>` on any page, flat blog with no tags/search, no internal links from posts to products, footer year stale. |
| Accessibility | Filename/empty alt text, no landmark structure, no keyboard-visible focus design, decorative images not hidden. |
| Performance | WordPress + page-builder + unoptimized images; heavy hero on every page. |
| Conversion | WhatsApp CTAs split across two numbers; map points to the wrong location; no quotation form. |

**Rebuild goal:** clean Laravel 12 + Tailwind + GSAP site, bilingual ID/EN, WhatsApp-first conversion, zero spam, all unknown data flagged `[CONFIRM]` instead of invented.

---

## 1. Method and coverage

- Crawled `wp-sitemap-posts-page-1.xml` and `wp-sitemap-posts-post-1.xml`.
- 16/16 page routes and 9/9 posts fetched and saved verbatim.
- Head/meta was **not** visible to the fetch tool (markdown only). Meta-description findings are marked client-reported/unverified.
- No spam text or spam URL is reproduced anywhere in this repo.

Coverage: **16 pages + 9 posts = 25 documents.**

---

## 2. SECURITY FINDING — injected casino spam (CRITICAL)

The old site contains injected Polish-language online-casino copy and links to gambling domains.

| Signal | Evidence |
|---|---|
| Injected paragraphs | Minimum 25 (home has 7; every other page and post has ≥1) |
| Inline body anchor | 1 (mid-sentence inside the home Galeri intro) |
| 5-link spam rows | 17 (one immediately above the footer CTA band on every page) |
| Link targets | **Differ per page** → randomized/obfuscated injection, consistent with a compromised theme/plugin, not a manual paste |
| Spam keywords observed | casino-brand names, "aviator", "non gamstop casino", "olimp bet", "chicken road" (recorded only as indicators — never linked) |

**Required actions**
1. Treat the WordPress install as compromised. Snapshot the DB and files before decommissioning.
2. Diff theme/plugins against clean upstream builds; check for an injected `mu-plugin`, modified `footer.php`, and scheduled tasks in `wp_options`.
3. Rotate any WordPress admin/DB credentials and hosting/FTP keys.
4. Search the new codebase in CI for spam keywords and gambling TLDs — must return zero.
5. Do **not** reuse any theme/plugin asset from the old install.

The Laravel rebuild ships with no third-party WP code, and `tests/Feature/NoSpamTest.php` guards against reintroduction.

---

## 3. Page inventory

| # | Old URL | Title | Main blocks | Key issues |
|---|---|---|---|---|
| 1 | `/` | Randoan – Pusat Jual Kubus Apung & Perahu Wisata | hero, 4 product teasers, paket wisata (3), galeri, klien map, 3 posts, CTA | 7 spam paragraphs + 1 inline spam anchor; only 4 of 6 products shown; duplicate icons |
| 2 | `/sejarah/` | Sejarah | founder story, timeline, TKDN 48%, logo meaning, kearifan lokal | no `<h1>`; spam |
| 3 | `/visi-misi/` | Visi & Misi | vision, 3 missions | no `<h1>`; spam |
| 4 | `/struktur/` | Struktur | **single image only** | not accessible, not translatable, not editable |
| 5 | `/tentang-kami/` | Tentang Kami | about copy | **orphan — not in nav** |
| 6 | `/kubus-apung/` | Kubus Apung | specs (3 sizes), advantages, applications, rescue boat, load test, tenda, floating building | rescue boat 1×3 vs 1,5×3 m; duplicated 21.600 kg; "m2" unit misuse; decimal separators mixed |
| 7 | `/perahu-atlit/` | Perahu Atlit | 4 boat types | no specs, no CTA specifics |
| 8 | `/dragon-boat/` | Dragon Boat | 10 & 20 person tables | width/height printed as "cm" (should be m) |
| 9 | `/speed-boat/` | Speed Boat | grade A/B/carbon, dimensions | weight "250" has no unit |
| 10 | `/perahu-wisata/` | Perahu Wisata | 5 tourism boat types | no prices, generic CTA |
| 11 | `/tempat-sampah/` | Tempat Sampah | benefits | no specs, no price |
| 12 | `/layanan/` | Layanan | repeats 3 paket wisata | literal placeholder text "Text content"; uses `http://wa.me/+62…` |
| 13 | `/galeri/` | Galeri | image grid | filename alt text; no categories; no lightbox semantics |
| 14 | `/artikel/` | Artikel | 9 posts, flat | no tags, no search, no pagination |
| 15 | `/klien/` | Klien | region icon grid | region names only, no clients/projects, reused icons, geography errors (Bima→NTB, Kampar/Kuantan Singingi→Riau) |
| 16 | `/kontak/` | Kontak | form + contacts | submit button renders "Δ"; map pins wrong place; 3 phone links |
| — | 9 posts | — | article body | zero internal links to products; 2 off-topic (DROP) |

---

## 4. Verified defects and fixes

### 4.1 Data correctness
| Defect | Fix in rebuild |
|---|---|
| Dragon Boat width/height shown in cm ("1.12 cm", "0,54 cm") | Store as metres (1.12 m / 0.54 m), flag source unit mismatch in admin `[CONFIRM]` |
| Speed Boat weight "250" without unit | `weight: null` + `[CONFIRM]`; never display a unitless number |
| Rescue boat 1×3 m vs 1,5×3 m | Two distinct records: "Rescue Boat 1×3 m" and "Load-test platform 1,5×3 m", each labelled |
| "21.600 kg" on two different tenda sizes | Both shown, second flagged `[CONFIRM]` |
| Buoyancy labelled per "m²" | Relabelled "per cube" |
| Mixed decimal separators | Locale formatter (`id`: 1.234,56 · `en`: 1,234.56) |

### 4.2 Copy
Typos fixed: `Internastional`→International, `menhadirkan`→menghadirkan, `bersal`→berasal, `TENDA APUNG DARUR`→Tenda Apung Darurat, `Kayak Sing`→Kayak Single. Also `disetiap`, `Pinjakan`, `mecoba`, `terbukit`, `mambangun`, `bebasis`, `komesil`, `1Unit`, `ROWING SKULLS`→Rowing Skulls, `PASAWARAN`→Pasuruan.

### 4.3 Structure / UX
- **Struktur**: image-only → real text-based org chart (admin-editable, `[CONFIRM]` names).
- **Layanan**: repeated packages → packages + 4-step process (Konsultasi → Penawaran → Produksi → Pengiriman & Instalasi), no invented claims.
- **Klien**: region icons → filterable region list + project cards (placeholder photos, `[CONFIRM]` project/year).
- **Kontak**: two WhatsApp cards (Marketing 1 +62 812 1968 0647, Marketing 2 +62 821 4880 8800), email, address, map pinned to factory.
- **Footer**: dynamic copyright year.
- **Products without published specs/prices**: "Minta Penawaran" CTA + `[CONFIRM]` placeholders. No invented price, standard or certification.

---

## 5. UX problems

1. Same hero banner on every page — no page identity.
2. Breadcrumb is plain text, not a landmark; no active nav state.
3. Mobile menu slides in decorative images that push nav items off-screen.
4. No sticky WhatsApp on mobile; CTA disappears on scroll.
5. Product spec tables are unstyled and overflow on mobile.
6. No search/filter on Galeri, Klien, Artikel.
7. No quotation form — only raw WhatsApp links with inconsistent numbers.
8. Footer `tel:` link is URL-encoded (`tel:+62%20…`) and cannot dial.

---

## 6. SEO issues

- **No `<h1>` on any page**; product pages start at `<h4>`.
- One shared meta description reported across all pages (unverified — head not visible to crawler); fix regardless.
- No canonical, no `hreflang`, no bilingual URLs.
- Blog: single category, no tags, no internal links to products (9/9).
- Stale `©2023`.
- No Organization/LocalBusiness/Product/Article JSON-LD.
- Sitemap exists but is WordPress-generated and includes orphan pages.

---

## 7. Accessibility issues

- Alt text = filenames or empty on nearly all images; worst on Galeri/Klien.
- Decorative images not marked `aria-hidden`.
- No visible focus styling; menus not keyboard-operable (hover-only submenu).
- Contrast on red-on-white CTA unverified against WCAG AA.
- Form errors not associated with fields; submit button unlabeled ("Δ").
- No skip link; no landmark roles.

---

## 8. Performance issues

- Page-builder + jQuery + slider + icon-font stack on every page.
- Large unoptimized JPG/PNG hero on all pages; no `srcset`/`loading="lazy"`.
- Render-blocking CSS/JS; no critical CSS.
- Repeated 1.5 MB+ hero on every route.

Rebuild targets: Lighthouse mobile ≥90 (Performance, A11y, Best Practices, SEO) on Home and Kubus Apung; lazy-load below fold; deferred GSAP; reserved aspect-ratio placeholders (no CLS).

---

## 9. Article decisions (from ARTICLES-INVENTORY.md)

| Article | Decision |
|---|---|
| Jembatan Apung Haji Endang | **KEEP** — floating bridge + Kubus Apung pitch |
| Jembatan Apung Kampung Laut Cilacap | **KEEP** — home-region proof |
| Makna Perahu Naga | **KEEP** — Dragon Boat product tie-in |
| Kapal Trimaran | **REWRITE** — add product CTA |
| Jenis Ombak Berbahaya | **REWRITE** — fix tsunami/ombak error, tie to safety |
| Perbedaan Mangrove dan Bakau | **REWRITE** — tie to paket wisata mangrove |
| Pulau Nusa Kambangan | **REWRITE/DROP** — weak commercial link |
| Samudra Pasifik | **DROP** (301 → `/artikel`) |
| Teknologi Navigasi Laut | **DROP** (301 → `/artikel`) |

---

## 10. Redirect map (old → new)

Locale-prefixed routes; `/` negotiates locale then 302s. Old URLs 301 to the `/id` equivalent.

| Old | New |
|---|---|
| `/` | `/id` |
| `/sejarah/` | `/id/sejarah` |
| `/visi-misi/` | `/id/visi-misi` |
| `/struktur/` | `/id/struktur` |
| `/tentang-kami/` | `/id/sejarah` (merged — see Q7) |
| `/kubus-apung/` | `/id/produk/kubus-apung` |
| `/perahu-atlit/` | `/id/produk/perahu-atlit` |
| `/dragon-boat/` | `/id/produk/dragon-boat` |
| `/speed-boat/` | `/id/produk/speed-boat` |
| `/perahu-wisata/` | `/id/produk/perahu-wisata` |
| `/tempat-sampah/` | `/id/produk/tempat-sampah` |
| `/layanan/` | `/id/layanan` |
| `/galeri/` | `/id/galeri` |
| `/artikel/` | `/id/artikel` |
| `/klien/` | `/id/klien` |
| `/kontak/` | `/id/kontak` |
| `/<post-slug>/` (×9) | `/id/artikel/<post-slug>` |
| 2 dropped posts | `/id/artikel` |

`/en/*` mirrors all of the above with English slugs.

---

## 11. Open questions — [CONFIRM]

1. [CONFIRM] Is the shared meta description real? (needs `view-source`; not visible to crawler)
2. [CONFIRM] Was the spam cleaned? Is the site still compromised?
3. [CONFIRM] Dragon Boat / Speed Boat units are metres? Real Speed Boat weight?
4. [CONFIRM] Correct buoyancy for the two tenda sizes (both say 21.600 kg)?
5. [CONFIRM] Keep `/tentang-kami/` in nav or merge into `/sejarah/`?
6. [CONFIRM] Any prices for Kubus Apung, Dragon Boat, Speed Boat, Perahu Atlit, Tempat Sampah? (none published)
7. [CONFIRM] TKDN 48% sitewide or per product? (only on `/sejarah/`)
8. [CONFIRM] Delete the 2 DROP posts (301) or keep as drafts?
9. [CONFIRM] "Amazon de' Cilacap" — owned, partnership or reseller?
10. [CONFIRM] Licence status of the stock/US-Navy images (do not reuse).
11. [CONFIRM] Client count per province for the home trust bar.
12. [CONFIRM] Org-chart names/positions for Struktur.
13. [CONFIRM] Kubus estimator formula with production team (widget is optional/phase 2).

---

## 12. Acceptance checklist

- [ ] 15 prompt pages exist in `/id` and `/en`
- [ ] Locale switcher preserves current page; choice remembered
- [ ] Every large image is an `x-image-placeholder`, listed in `IMAGE_MANIFEST.md`
- [ ] No spam text/links anywhere (CI guard test)
- [ ] All `[CONFIRM]` values flagged in admin, not shown as public facts
- [ ] GSAP respects `prefers-reduced-motion`
- [ ] Lighthouse mobile ≥90 on Home and Kubus Apung
- [ ] Contact/quotation form tested (Pest)
- [ ] 301 redirects from all old URLs
- [ ] Sitemap + robots + JSON-LD + hreflang
