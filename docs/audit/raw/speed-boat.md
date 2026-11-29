# speed-boat
- URL: https://www.randoan.com/speed-boat/
- Page title (from <title>): Speed Boat – Randoan
- Meta description: not present in fetched markdown (verify in raw HTML)
- H1: not present (banner "Produk" is breadcrumb text)
- H2/H3 headings (list):
  - H4: SPEED BOAT
- Last modified / date if visible: not present

## Body text (verbatim Indonesian, cleaned of nav/footer repetition)
SPEED BOAT
Fiber Glass Grade A | Grand B | Carbon

[Spec table — see below]

[informasi dan pemesanan]

## Specs / data
| MATERIAL | PANJANG | LEBAR | TINGGI | KAPASITAS | BERAT PERAHU |
|---|---|---|---|---|---|
| Carbon/Fiber Glass | 12,5 m | 1.13 cm | 0,54 cm | 4-6 Orang | 250 |

## Images (URL + alt/title)
- https://www.randoan.com/wp-content/uploads/2025/01/non-slider.jpg | title "Non-Slider" | page hero
- https://www.randoan.com/wp-content/uploads/2023/06/judul.png | title "judul" | section heading graphic
- https://www.randoan.com/wp-content/uploads/2023/06/jual-speed-boat1.jpg | title "JUAL SPEED BOAT(1)" | above spec table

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
- CRITICAL unit error: LEBAR "1.13 cm" and TINGGI "0,54 cm" — should be metres (~1.13 m / 0.54 m), not cm.
- Missing unit: BERAT PERAHU "250" has no unit (should be "250 kg").
- Decimal separator inconsistency: "12,5" (comma) vs "1.13"/"0,54" (dot + comma mixed) in same table.
- Material label inconsistent: heading says "Fiber Glass Grade A | Grand B | Carbon" but table cell says "Carbon/Fiber Glass" only.
- No H1; minimal descriptive copy (table only) — thin content.
