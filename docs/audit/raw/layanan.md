# layanan
- URL: https://www.randoan.com/layanan/
- Page title (from <title>): Layanan – Randoan
- Meta description: not present in fetched markdown (verify in raw HTML)
- H1: not present (banner "Layanan" is breadcrumb text)
- H2/H3 headings (list):
  - H3: Amazon de’ Cilacap
- Last modified / date if visible: not present

## Body text (verbatim Indonesian, cleaned of nav/footer repetition)
Amazon de’ Cilacap
Paket Wisata

“Sempurnakan Pengalaman Berlibur Anda Dengan Menjelajah Hutan Mangrove Terbesar Di Pesisir Selatan Laut Jawa”

01. Enjoy — IDR. 8.000.000 — Paket Wisata + 2 Unit Kayak Sing — [Booking]
02. Fun — IDR. 9.000.000 — Paket Wisata + 2 Unit Kayak Sing, 1 Unit Speed Boat — [Booking]
03. Happy — IDR. 10.000.000 — Paket Wisata + 2 Unit Kayak Sing, 1 Unit Speed Boat, 1Unit Jetski — [Booking]

Text content

## Specs / data
| Paket | Harga | Isi |
|---|---|---|
| 01. Enjoy | IDR. 8.000.000 | Paket Wisata + 2 Unit Kayak Sing |
| 02. Fun | IDR. 9.000.000 | Paket Wisata + 2 Unit Kayak Sing, 1 Unit Speed Boat |
| 03. Happy | IDR. 10.000.000 | Paket Wisata + 2 Unit Kayak Sing, 1 Unit Speed Boat, 1Unit Jetski |

## Images (URL + alt/title)
- https://www.randoan.com/wp-content/uploads/2025/01/non-slider.jpg | title "Non-Slider" | page hero
- https://www.randoan.com/wp-content/uploads/2023/06/icon-60x44.png | title "icon" | package icon (x3)

## Links / CTAs (WhatsApp numbers, map links, social)
- "Pesan Sekarang": http://wa.me/+6282148808800 (note: plain http + leading "+" in number — nonstandard)
- "Booking" x3: https://api.whatsapp.com/send?phone=6282148808800
- Footer: tel:+62%20821%204880%208800 ("+62 821 4880 8800")
- Footer: https://api.whatsapp.com/send?phone=6281219680647 ("+62 812 1968 0647")
- Footer: https://api.whatsapp.com/send?phone=6282148808800 ("+62 821 4880 8800")
- Map: https://maps.app.goo.gl/wm1Mo79sRHohsrap6
- Facebook: https://www.facebook.com/profile.php?id=61571492888584
- Instagram: https://www.instagram.com/randoan_indonesia

## Observed issues
- SPAM INJECTION: Polish casino text present in footer/body. One ~10-sentence Polish paragraph inserted after "Text content", before the footer.
- SPAM INJECTION: row of 5 foreign-language gambling links above the "Hubungi Kami" footer CTA.
- PLACEHOLDER LEAK: literal text "Text content" left in the page body (unfinished content block).
- CTA link malformed: "Pesan Sekarang" uses `http://wa.me/+6282148808800` (http, and "+" prefix) — differs from the `api.whatsapp.com/send?phone=` pattern used everywhere else.
- Typo/inconsistent: "1Unit Jetski" missing space; "Kayak Sing" likely "Kayak Single".
- Price format inconsistent: "IDR. 8.000.000" stray period after IDR.
- Duplicate content: this "Paket Wisata" block is identical to the homepage packages block (no unique layanan detail).
- No H1; page has essentially no service description beyond the 3 packages.
