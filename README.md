# Randoan

Bilingual (Indonesian / English) Laravel 12 rebuild of the Randoan watercraft site. WhatsApp inquiry and quotation are the primary conversion paths.

## Stack

- Laravel 12, SQLite, Blade components, Livewire 3
- Filament 5 admin panel at `/admin`
- spatie/laravel-translatable for text fields
- Tailwind CSS v4 via Vite, GSAP, Lenis, Swiper
- Pest 3

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Set `APP_URL=https://www.randoan.com` in `.env` for canonical URLs and the sitemap.

## Images

Place manual image drops in `public/images/`. Missing files degrade to a labelled placeholder via `<x-media>`. See `IMAGE_MANIFEST.md` for expected paths.

## Content

Static page copy lives in `lang/id/pages.php` and `lang/en/pages.php`. Products, articles, and gallery items are seeded from `database/seeders/data/` and `GallerySeeder`. Items marked `[CONFIRM]` in `AUDIT.md` still need source verification before publication.

## Security

The compromised WordPress source contained injected Polish casino spam. None of it was copied. `tests/Feature/NoSpamTest.php` guards both source files and rendered pages.

## Tests

```bash
php artisan test
```

The suite covers locale routing, legacy 301 redirects, localized detail routes, the spam guard, and quotation-form validation, rate limiting, and honeypot behaviour.
