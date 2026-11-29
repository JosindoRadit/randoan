# dragon-boat
- URL: https://www.randoan.com/dragon-boat/
- Page title (from <title>): Dragon Boat – Randoan
- Meta description: not present in fetched markdown (verify in raw HTML)
- H1: not present (banner "Produk" is breadcrumb text)
- H2/H3 headings (list): none detected (spec table only)
- Last modified / date if visible: not present

## Body text (verbatim Indonesian, cleaned of nav/footer repetition)
[Spec table — see below]

[informasi dan pemesanan]

## Specs / data
| KAPASITAS | PANJANG | LEBAR | TINGGI | BERAT PERAHU |
|---|---|---|---|---|
| 10 orang | 9 m | 1.12 cm | 0, 54 cm | 175 kg |
| 20 Orang | 12,5 m | 1.13 cm | 0, 54 cm | 250 kg |

## Images (URL + alt/title)
- https://www.randoan.com/wp-content/uploads/2025/01/non-slider.jpg | title "Non-Slider" | page hero
- https://www.randoan.com/wp-content/uploads/2023/06/dragon-boat-randoan1.jpg | title "dragon boat - randoan(1)" | above spec table

## Links / CTAs (WhatsApp numbers, map links, social)
- "Pesan Sekarang": https://api.whatsapp.com/send?phone=6282148808800
- "informasi dan pemesanan": https://api.whatsapp.com/send?phone=6282148808800
- Footer: tel:+62%20821%204880%208800 ("+62 821 4880 8800")
- Footer: https://api.whatsapp.com/send?phone=6281219680647 ("+62 812 1968 0647")
- Footer: https://api.whatsapp.com/send?phone=6282148808800 ("+62 821 4880 8800")
- Map: https://maps.app.goo.gl/wm1Mo79sRHohsrap6
- Facebook: https://www.facebook.com/profile.php?id=61571492888584
- Instagram: https://www.instagram.com/randoan_indonesia

## Observed issues
- SPAM INJECTION: Polish casino text present in footer/body. One ~10-sentence Polish paragraph inserted after the spec table, before the footer.
- SPAM INJECTION: row of 5 foreign-language gambling links above the "Hubungi Kami" footer CTA.
- CRITICAL unit error: LEBAR "1.12 cm" and "1.13 cm" — a dragon boat is not 1 cm wide; should be ~1.12 m / 1.13 m (or 112 cm).
- Unit error: TINGGI "0, 54 cm" — should be 0,54 m / 54 cm; also stray space after comma ("0, 54").
- Decimal separator inconsistency: "1.12" (dot) vs "12,5" (comma) vs "0, 54" in same table.
- Missing unit clarity on BERAT PERAHU (kg present, OK) but LEBAR/TINGGI units wrong.
- "10 orang" vs "20 Orang" capitalization inconsistent.
- No H1, no descriptive copy (table only) — thin content.
