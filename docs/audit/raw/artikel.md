# artikel
- URL: https://www.randoan.com/artikel/
- Page title (from <title>): Artikel – Randoan
- Meta description: not present in fetched markdown (verify in raw HTML)
- H1: not present (banner "Artikel" is breadcrumb text)
- H2/H3 headings (list):
  - H3: Artikel Terbaru
  - H2 (post titles, 9x)
- Last modified / date if visible: sitemap lastmod 2026-07-23

## Body text (verbatim Indonesian, cleaned of nav/footer repetition)
Artikel

Contact us for more information. [Pesan Sekarang]

Artikel Terbaru

Dapatkan informasi terbaru lainnya hanya di www.randoan.com

Juni 18, 2025 — Jembatan Apung Haji Endang: Akses Cepat Sekaligus Polemik di Karawang
Juni 10, 2025 — Samudra Pasifik: Sang Raksasa Biru yang Luas dan Ganas
Juni 9, 2025 — Bagaimana Teknologi Membantu Menjaga Keamanan dan Navigasi Laut
Mei 8, 2025 — Mengenal Kapal Trimaran: Si Gesit Tiga Lambung
Februari 18, 2025 — Jenis Ombak Laut yang Berbahaya dan Tips Keselamatan di Pantai
Februari 17, 2025 — Jembatan Apung Kampung Laut Cilacap: Inovasi Infrastruktur yang Mempermudah Mobilitas Warga
Februari 17, 2025 — Perbedaan Mangrove dan Bakau, Berikut Penjelasannya
Februari 12, 2025 — Pulau Nusa Kambangan: Sejarah, Keunikan, dan Misteri yang Menyelimuti
Januari 31, 2025 — Mendayung Sejarah dan Makna Perahu Naga: Dari Tradisi hingga Modernitas

## Specs / data
Blog index: 9 posts, all on one page, no pagination, no category filter, no search.
Single category: `artikel`. No tags used on any post.

## Images (URL + alt/title)
- https://www.randoan.com/wp-content/uploads/2025/01/non-slider.jpg | title "Non-Slider" | page hero
- No featured images rendered in the index listing (title + date only).

## Links / CTAs (WhatsApp numbers, map links, social)
- "Pesan Sekarang": https://api.whatsapp.com/send?phone=6282148808800
- Footer: tel:+62%20821%204880%208800 ("+62 821 4880 8800")
- Footer: https://api.whatsapp.com/send?phone=6281219680647 ("+62 812 1968 0647")
- Footer: https://api.whatsapp.com/send?phone=6282148808800 ("+62 821 4880 8800")
- Map: https://maps.app.goo.gl/wm1Mo79sRHohsrap6
- Facebook: https://www.facebook.com/profile.php?id=61571492888584
- Instagram: https://www.instagram.com/randoan_indonesia

## Observed issues
- SPAM INJECTION: Polish casino text present in footer/body. One ~10-sentence Polish paragraph inserted between the last post title and the copyright line. The injected anchor target differs from other pages (per-page randomized injection).
- SPAM INJECTION: row of 5 foreign-language gambling links above the "Hubungi Kami" footer CTA.
- No featured images/excerpts in the listing — plain title+date list, no click affordance, no thumbnails despite every post having a featured image.
- No pagination, no search, no category archive (only one category exists, `artikel`).
- No H1 on the archive.
- Date format inconsistent with the rest of the site ("Juni 18, 2025" vs "18 Juni 2025" used inside posts).
- Two posts share the same date (Feb 17, 2025) and are ordered Mangrove-after-Jembatan, while sitemap lastmod puts Mangrove later — ordering is by date only, fine but unlabeled.
- Footer "News" widget hardcodes only the 2 newest posts rather than deriving from this index.
