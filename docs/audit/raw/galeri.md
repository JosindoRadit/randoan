# galeri
- URL: https://www.randoan.com/galeri/
- Page title (from <title>): Galeri – Randoan
- Meta description: not present in fetched markdown (verify in raw HTML)
- H1: not present (banner "Galeri" is breadcrumb text)
- H2/H3 headings (list): none detected
- Last modified / date if visible: not present

## Body text (verbatim Indonesian, cleaned of nav/footer repetition)
not present — page is a pure image gallery with no text copy.

## Specs / data
not present

## Images (URL + alt/title)
(gallery; each image appears as thumbnail + lightbox duplicate — unique files listed once, in page order)
- https://www.randoan.com/wp-content/uploads/2025/01/non-slider.jpg | title "Non-Slider" | page hero
- https://www.randoan.com/wp-content/uploads/2025/01/photoroom-20250114-135537.png | title "Photoroom-20250114_135537" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/photoroom-20230620-175507.png | title "PhotoRoom-20230620_175507" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/photoroom-20230626-122628.png | title "PhotoRoom-20230626_122628" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/photoroom-20230626-122022.png | title "PhotoRoom-20230626_122022" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/photoroom-20230705-094956.png | title "PhotoRoom-20230705_094956" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/photoroom-20231012-112419.png | title "PhotoRoom-20231012_112419" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/photoroom-20231012-112627.png | title "PhotoRoom-20231012_112627" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/foto-1.jpg | title "foto 1" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/foto-2-1-scaled.jpg | title "foto 2" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/foto-3-1-scaled.jpg | title "foto 3" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/foto-5-1.jpg | title "foto 5" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/1.jpg | title "1" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/2.jpg | title "2" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/5.jpg | title "5" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/6.jpg | title "6" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/7.jpg | title "7" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/8.jpg | title "8" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/canoe-double.jpg | title "CANOE DOUBLE" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/3.jpg | title "3" | gallery
- https://www.randoan.com/wp-content/uploads/2023/11/4.jpg | title "4" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-2.jpg | title "galeri randoan (2)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-3.jpg | title "galeri randoan (3)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-4.jpg | title "galeri randoan (4)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-5.jpg | title "galeri randoan (5)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-6.jpg | title "galeri randoan (6)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-7.jpg | title "galeri randoan (7)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-8.jpg | title "galeri randoan (8)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-10.jpg | title "galeri randoan (10)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-12.jpg | title "galeri randoan (12)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-11.jpg | title "galeri randoan (11)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-9.jpg | title "galeri randoan (9)" | gallery
- https://www.randoan.com/wp-content/uploads/2023/06/galeri-randoan-1.jpg | title "galeri randoan (1)" | gallery
- https://www.randoan.com/wp-content/uploads/2025/01/foto-4-1-scaled.jpg | title "foto 4" | gallery

## Links / CTAs (WhatsApp numbers, map links, social)
- "Pesan Sekarang": https://api.whatsapp.com/send?phone=6282148808800
- Footer: tel:+62%20821%204880%208800 ("+62 821 4880 8800")
- Footer: https://api.whatsapp.com/send?phone=6281219680647 ("+62 812 1968 0647")
- Footer: https://api.whatsapp.com/send?phone=6282148808800 ("+62 821 4880 8800")
- Map: https://maps.app.goo.gl/wm1Mo79sRHohsrap6
- Facebook: https://www.facebook.com/profile.php?id=61571492888584
- Instagram: https://www.instagram.com/randoan_indonesia

## Observed issues
- SPAM INJECTION: Polish casino text present in footer/body. One ~10-sentence Polish paragraph inserted after the gallery grid, before the footer.
- SPAM INJECTION: row of 5 foreign-language gambling links above the "Hubungi Kami" footer CTA.
- Accessibility/SEO: all alt text is meaningless (filenames like "1", "2", "foto 1", "galeri randoan (5)"). No descriptive alt.
- Image ordering is chaotic (1,2,5,6,7,8,canoe-double,3,4... then galeri-randoan-10,12,11,9,1) — sequence not curated; some numbers missing (galeri-randoan has no 13+, "foto" set skips nothing but ordering odd).
- Filename/case inconsistency: "Photoroom-20250114" vs "PhotoRoom-20230620" (case differs).
- No text content at all (no H1, no intro) — thin page.
- Every image duplicated in DOM (thumbnail + lightbox) → heavy page.
- Large "scaled" images served (2560px) with no responsive srcset evident in extraction.
