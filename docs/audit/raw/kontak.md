# kontak
- URL: https://www.randoan.com/kontak/
- Page title (from <title>): Kontak – Randoan
- Meta description: not present in fetched markdown (verify in raw HTML)
- H1: not present (banner "Kontak" is breadcrumb text)
- H2/H3 headings (list): none detected (labels "Phone", "E-mail", "Alamat" are plain text)
- Last modified / date if visible: not present

## Body text (verbatim Indonesian, cleaned of nav/footer repetition)
Kontak

Contact us for more information. [Pesan Sekarang]

Hubungi Kami!

Untuk mendapatkan informasi layanan kami & lainnya silahkan segera hubungi nomor yang tertera dibawah ini.

Phone

+62 812 1968 0647 (Marketing 1)
+62 821 4880 8800 (Marketing 2)

E-mail

info@randoan.com

Alamat

Jl. Raya Wanasri , Kemandoran, Jambusari, Kec. Jeruklegi, Kab. Cilacap, Central Java 53252

[contact form present — fields not captured in markdown; submit button renders as "Δ"]

## Specs / data
Contact details (verbatim):
| Label | Value |
|---|---|
| Phone (Marketing 1) | +62 812 1968 0647 |
| Phone (Marketing 2) | +62 821 4880 8800 |
| E-mail | info@randoan.com |
| Alamat | Jl. Raya Wanasri , Kemandoran, Jambusari, Kec. Jeruklegi, Kab. Cilacap, Central Java 53252 |

## Images (URL + alt/title)
- https://www.randoan.com/wp-content/uploads/2025/01/non-slider.jpg | title "Non-Slider" | page hero

## Links / CTAs (WhatsApp numbers, map links, social)
- "Pesan Sekarang": https://api.whatsapp.com/send?phone=6282148808800
- Phone Marketing 1: https://api.whatsapp.com/send?phone=6281219680647 ("+62 812 1968 0647 (Marketing 1)")
- Phone Marketing 2: https://api.whatsapp.com/send?phone=6282148808800 ("+62 821 4880 8800 (Marketing 2)")
- E-mail: mailto:info@randoan.com
- Footer: tel:+62%20821%204880%208800 ("+62 821 4880 8800")
- Footer: https://api.whatsapp.com/send?phone=6281219680647 ("+62 812 1968 0647")
- Footer: https://api.whatsapp.com/send?phone=6282148808800 ("+62 821 4880 8800")
- Map: https://maps.app.goo.gl/wm1Mo79sRHohsrap6 (footer link only; no map embed captured on page body)
- Facebook: https://www.facebook.com/profile.php?id=61571492888584
- Instagram: https://www.instagram.com/randoan_indonesia

## Observed issues
- SPAM INJECTION: Polish casino text present in footer/body. One ~10-sentence Polish paragraph inserted below the contact form, before the footer.
- SPAM INJECTION: row of 5 foreign-language gambling links above the "Hubungi Kami" footer CTA.
- Form submit button label renders as "Δ" (delta glyph) instead of a readable label ("Kirim"/"Send") — broken/placeholder submit text.
- No map embed on the contact page itself despite having an address (only a footer link to Google Maps).
- Address formatting: stray space before comma ("Wanasri , Kemandoran"); mixed language "Central Java" instead of "Jawa Tengah"; no postal-code label.
- No H1; "Hubungi Kami!" is not a heading element.
- No business hours, no contact form field labels captured (may be unlabeled inputs — verify in raw HTML).
- Phone numbers duplicated between page body and footer (same two numbers) — consistent but redundant.
