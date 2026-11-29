# SITEMAP — randoan.com (Phase 0 audit)

Source of truth: `wp-sitemap-posts-page-1.xml` and `wp-sitemap-posts-post-1.xml`, fetched 29 Nov 2026.
**The site has 16 page routes, not 15.** See "Answer to the 15-route question" below.

## 1. Route inventory

### 1.1 Pages (16)
| # | Route | Title | In nav? | Audited in raw/? |
|---|---|---|---|---|
| 1 | `/` | Randoan – Pusat Jual Kubus Apung & Perahu Wisata | yes (Home) | yes |
| 2 | `/sejarah/` | Sejarah – Randoan | yes (Profil ▸) | yes |
| 3 | `/visi-misi/` | Visi & Misi – Randoan | yes (Profil ▸) | yes |
| 4 | `/struktur/` | Struktur – Randoan | yes (Profil ▸) | yes |
| 5 | `/tentang-kami/` | Tentang Kami – Randoan | **NO — orphan** | yes (added this pass) |
| 6 | `/kubus-apung/` | Kubus Apung – Randoan | yes (Produk ▸) | yes |
| 7 | `/perahu-atlit/` | Perahu Atlit – Randoan | yes (Produk ▸) | yes |
| 8 | `/dragon-boat/` | Dragon Boat – Randoan | yes (Produk ▸) | yes |
| 9 | `/speed-boat/` | Speed Boat – Randoan | yes (Produk ▸) | yes |
| 10 | `/perahu-wisata/` | Perahu Wisata – Randoan | yes (Produk ▸) | yes |
| 11 | `/tempat-sampah/` | Tempat Sampah – Randoan | yes (Produk ▸) | yes |
| 12 | `/layanan/` | Layanan – Randoan | yes | yes |
| 13 | `/galeri/` | Galeri – Randoan | yes | yes |
| 14 | `/artikel/` | Artikel – Randoan | yes | yes (added this pass) |
| 15 | `/klien/` | Klien – Randoan | yes | yes |
| 16 | `/kontak/` | Kontak – Randoan | yes | yes |

### 1.2 Posts (9)
All under one category `artikel`, no tags. Full inventory + decisions: `ARTICLES-INVENTORY.md`.

| Date | Slug |
|---|---|
| 2025-06-18 | `/jembatan-apung-haji-endang-akses-cepat-sekaligus-polemik-di-karawang/` |
| 2025-06-10 | `/samudra-pasifik-sang-raksasa-biru-yang-luas-dan-ganas/` |
| 2025-06-09 | `/bagaimana-teknologi-membantu-menjaga-keamanan-dan-navigasi-laut/` |
| 2025-05-08 | `/mengenal-kapal-trimaran-si-gesit-tiga-lambung/` |
| 2025-02-18 | `/jenis-ombak-laut-yang-berbahaya-dan-tips-keselamatan-di-pantai/` |
| 2025-02-17 | `/jembatan-apung-kampung-laut-cilacap-inovasi-infrastruktur-yang-mempermudah-mobilitas-warga/` |
| 2025-02-17 | `/perbedaan-mangrove-dan-bakau-berikut-penjelasannya/` |
| 2025-02-12 | `/pulau-nusa-kambangan-sejarah-keunikan-dan-misteri-yang-menyelimuti/` |
| 2025-01-31 | `/mendayung-sejarah-dan-makna-perahu-naga-dari-tradisi-hingga-modernitas/` |

### 1.3 Answer to the 15-route question
The sitemap lists **16** page routes, so the "15" figure is off by one. My original 14-page audit covered every route in the nav **except**:

1. **`/tentang-kami/`** — the page you were most likely counting as the 15th. It was missed because the Profil menu contains only Sejarah, Visi & Misi and Struktur; Tentang Kami is an **orphan page** reachable only via the sitemap or a direct URL. This is a real site defect, not just an audit gap.
2. **`/artikel/`** — the blog index. If you counted it as "the blog" rather than a page, that explains 15 = 14 + tentang-kami.

Both were fetched and audited in this pass, so coverage is now **16/16 pages + 9/9 posts**. (Also in the sitemap: `tbuilder_layout_part` and `tglobal_style` CPTs — WordPress template-builder fragments, not public routes; excluded.)

## 2. Navigation tree (as rendered)

```
Home
Profil
  ├── Sejarah
  ├── Visi & Misi
  └── Struktur
Produk
  ├── Kubus Apung
  ├── Perahu Atlit
  ├── Dragon Boat
  ├── Speed Boat
  ├── Perahu Wisata
  └── Tempat Sampah
Layanan
Galeri
Artikel
Klien
Kontak
```

Gaps: no `Tentang Kami` (orphan), no `Layanan` children (paket wisata has no dedicated route), no search, no sitemap/footer links to `tentang-kami`.

## 3. Shared components (rebuilt once, used on all 16 pages)

| Component | Contents | Notes |
|---|---|---|
| Header | logo `logo-randoan-2.png`, 6 top-level nav items, "Hubungi Customer Service: +62 821 4880 8800" WhatsApp button, FB/IG icons, mobile slide-in menu | mobile menu slides two decorative images (`jlraya-wanasri…png`, `bg-web-n.jpg`) |
| Page hero | always `non-slider.jpg` + breadcrumb ("Home ▸ X") + "Contact us for more information." + "Pesan Sekarang" CTA | **same banner image on every page**; breadcrumb is plain text, not a heading |
| CTA band | "Hubungi Kami" + WhatsApp | immediately preceded by the 5-link spam row |
| Footer | About blurb, Instagram, address (maps link), 3 phone links, News widget (2 newest posts, hardcoded), ©2023 | `tel:` link is URL-encoded-spaces → invalid |
| Product spec table | 2-column or 6-column table, unstyled | used on 5 product pages |

## 4. Canonical data (single source for the rebuild)

**Contact** — WhatsApp Marketing 1 `+62 812 1968 0647`, Marketing 2 `+62 821 4880 8800`, email `info@randoan.com`, address `Jl. Raya Wanasri, Kemandoran, Jambusari, Kec. Jeruklegi, Kab. Cilacap, Central Java 53252`, maps `https://maps.app.goo.gl/wm1Mo79sRHohsrap6`, FB `profile.php?id=61571492888584`, IG `randoan_indonesia`.

**Kubus Apung (HDPE)** — Besar 50×50×50 cm, 8 kg, 300 kg buoyancy · Sedang 50×50×40 cm, 7 kg, 250 kg · Kecil 50×50×25 cm, 6 kg, 200 kg.

**Paket Wisata** — 01 Enjoy IDR 8.000.000 (wisata + 2 kayak single) · 02 Fun IDR 9.000.000 (+ 1 speed boat) · 03 Happy IDR 10.000.000 (+ 1 jetski).

**Dragon Boat** — 10 orang: 9 m, 1.12 m*, 0,54 m*, 175 kg · 20 orang: 12,5 m, 1.13 m*, 0,54 m*, 250 kg. (*site prints these as cm — see defects)
**Speed Boat** — Carbon/Fiber Glass, 12,5 m, 1.13 m*, 0,54 m*, 4–6 orang, 250 kg*.
**Founder** — Miskun, Kampung Laut/Cilacap; athlete → international rowing coach; business 2009; RANDOAN brand 2015. TKDN 48% (claimed on `/sejarah/` only).

## 5. Defect register

### 5.1 Required items

**D-01 · Identical meta description on all pages** — *[CONFIRM]*
Reported by client: every page shares one `<meta name="description">`. I could **not** verify this: the fetch tool strips `<head>`, and all 16 raw audit files record `not present in fetched markdown`. Recorded here as a client-reported defect, unverified. Fix regardless: write per-page descriptions in the rebuild. Verify by `view-source:` or `curl` on 3 routes.

**D-02 · Casino spam injection register** — location and count only, no text reproduced

| Page | Injected paragraphs | Inline anchor in body copy | 5-link row above CTA |
|---|---|---|---|
| `/` home | **7** | **1** (mid-sentence, Galeri intro) | yes |
| `/sejarah/` | 1 | — | yes |
| `/visi-misi/` | 1 | — | yes |
| `/struktur/` | 1 | — | yes |
| `/tentang-kami/` | 1 | — | yes |
| `/kubus-apung/` | 1 | — | yes |
| `/perahu-atlit/` | 1 | — | yes |
| `/dragon-boat/` | 1 | — | yes |
| `/speed-boat/` | 1 | — | yes |
| `/perahu-wisata/` | 1 | — | yes |
| `/tempat-sampah/` | 1 | — | yes |
| `/layanan/` | 1 | — | yes |
| `/galeri/` | 1 | — | yes |
| `/artikel/` | 1 | — | yes |
| `/klien/` | 1 | — | yes |
| `/kontak/` | 1 | — | yes |
| all 9 posts | 1 each | — | yes |

Totals: **25 injected paragraphs, 1 inline body anchor, 17 five-link rows.**
Key finding: the injected **link targets differ per page** (confirmed on two newly fetched routes), so this is randomized/obfuscated injection, not one hardcoded string — consistent with a compromised plugin or theme, not a manual paste. Treat as a **security incident**: before migration, snapshot the DB, diff the theme/plugins against a clean WordPress build, and check for an injected mu-plugin or modified `footer.php`. Do not reuse any theme/plugin files from this install.
Counts marked 1 are the minimum observed; the original 14 fetches were truncated mid-page, so an exact count needs a raw-HTML pass — *[CONFIRM]*.

**D-03 · Open questions** — see §6.

### 5.2 Structural / SEO
- **No `<h1>` on any of the 16 pages.** Headings start at h2/h3/h4; product pages use h4 as the top-level title.
- Breadcrumb ("Home ▸ X") is plain text, not a heading or structured data.
- **Orphan page** `/tentang-kami/` — in sitemap, absent from nav.
- Zero internal links from any post to any product or money page (9/9 posts).
- All 9 posts in one flat category, no tags, no pagination, no search.
- Homepage title says "Perahu Wisata" while the logo/footer blurb says "Perahu Fiber" — inconsistent positioning.
- `©2023` in footer, site content dated 2025–2026.

### 5.3 Data correctness (fix before publishing specs)
- **Dragon Boat / Speed Boat width and height are printed in cm** ("1.12 cm", "0,54 cm") — physically impossible; should be metres.
- **Speed Boat weight has no unit** ("250").
- **Kubus Apung rescue boat is both 1×3 m and 1,5×3 m** on the same page (spec table vs load-test section).
- **"Daya Apung 21.600 kg" is repeated for two different tenda sizes** (6×12 m / 25–40 pax and 7×9 m / 10–20 pax) — implausible duplication.
- Buoyancy unit labelled "Daya Apung / Kubus **m2**" — should be per unit.
- Decimal separators mixed within one table (`.` vs `,`).

### 5.4 Content / copy
- `/layanan/` ships a literal placeholder block: **"Text content"**.
- `/kontak/` form submit button renders as **"Δ"**.
- `/layanan/` CTA uses `http://wa.me/+62…` — the only page not using the `api.whatsapp.com/send?phone=` pattern.
- `tel:` link uses URL-encoded spaces (`tel:+62%20821%204880%208800`) → will not dial.
- Typos: "disetiap", "Pinjakan", "Flexible", "mecoba", "terbukit", "mambangun", "bebasis", "komesil", "1Unit", "Kayak Sing", "ROWING SKULLS", "Kulonprogo", "PASAWARAN".
- Geography errors: Bima labelled NTT (it is NTB); Kampar and Kuantan Singingi labelled Kepulauan Riau (both are Riau).
- Mixed language: "Central Java", "Contact us for more information.", "Restaurant", "Fiber Glass".
- Duplicate/reused images: Yogyakarta card reuses the Jawa Barat file; DKI Jakarta reuses the Jawa Tengah file; a Kubus Apung photo appears in the Perahu Wisata gallery.
- Alt text is filenames or empty on nearly all images (worst: `/galeri/`, `/klien/`).

## 6. Open questions — [CONFIRM] before Phase 1

1. **[CONFIRM]** Is the identical meta description real? Needs a `<head>`/`view-source` check on 3 routes (I could not see `<head>`).
2. **[CONFIRM]** Exact spam paragraph count per page from raw HTML (fetches were truncated; observed minimums in D-02).
3. **[CONFIRM]** Was the spam injection cleaned before, or is the site still compromised? Check `wp_options`, active plugins, and `footer.php` mtime.
4. **[CONFIRM]** Which WhatsApp number is primary? Body CTAs split between `6282148808800` and `6281219680647`; Marketing 1 vs 2 ordering differs between `/kontak/` and the footer.
5. **[CONFIRM]** Correct units for Dragon Boat and Speed Boat (confirm metres) and the real weight of the Speed Boat.
6. **[CONFIRM]** Correct buoyancy figures for the two tenda apung sizes.
7. **[CONFIRM]** Is `/tentang-kami/` supposed to be in the nav, or should it be merged into `/sejarah/`?
8. **[CONFIRM]** Are there prices for Kubus Apung units, Dragon Boat, Speed Boat, Perahu Atlit, Tempat Sampah? None are published anywhere — "hubungi kami" only.
9. **[CONFIRM]** Does TKDN 48% apply sitewide or to specific products? Currently only on `/sejarah/`.
10. **[CONFIRM]** Delete the 2 DROP posts (301 to `/artikel/`) or keep as drafts? (Recommendation in `ARTICLES-INVENTORY.md`.)
11. **[CONFIRM]** Is the "Amazon de' Cilacap" paket wisata an owned operation, a partnership, or a reseller arrangement? It is the only revenue product with published prices.
12. **[CONFIRM]** Who owns the 4 stock/US-Navy images (Unsplash photo, 2× US Navy, Q95) — licence status for reuse.

## 7. Rebuild route map (proposed, pending approval)
Keep all 16 public URLs to avoid redirect debt, except merge `/tentang-kami/` into `/sejarah/` if Q7 says so. Posts: 9 kept URLs, 2 of them 301'd if dropped. No Phase 1 work started.
