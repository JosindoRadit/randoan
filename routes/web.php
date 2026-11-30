
<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$segments = [
    'history' => ['id' => 'sejarah', 'en' => 'history'],
    'vision' => ['id' => 'visi-misi', 'en' => 'vision-mission'],
    'structure' => ['id' => 'struktur', 'en' => 'structure'],
    'products' => ['id' => 'produk', 'en' => 'products'],
    'services' => ['id' => 'layanan', 'en' => 'services'],
    'gallery' => ['id' => 'galeri', 'en' => 'gallery'],
    'articles' => ['id' => 'artikel', 'en' => 'articles'],
    'clients' => ['id' => 'klien', 'en' => 'clients'],
    'contact' => ['id' => 'kontak', 'en' => 'contact'],
];

Route::get('/', function (Request $request) {
    $locale = $request->cookie('locale')
        ?? $request->session()->get('locale')
        ?? $request->getPreferredLanguage(config('randoan.locales'))
        ?? config('randoan.default_locale');

    if (!in_array($locale, config('randoan.locales'), true)) {
        $locale = config('randoan.default_locale');
    }

    return redirect()->route($locale . '.home');
})->name('root');

foreach (config('randoan.locales') as $locale) {
    Route::prefix($locale)
        ->name($locale . '.')
        ->middleware(SetLocale::class)
        ->group(function () use ($segments, $locale) {

            $s = fn(string $key) => $segments[$key][$locale];

            Route::get('/', [HomeController::class, 'index'])
                ->name('home');

            Route::get($s('history'), [PageController::class, 'history'])
                ->name('history');

            Route::get($s('vision'), [PageController::class, 'vision'])
                ->name('vision');

            Route::get($s('structure'), [PageController::class, 'structure'])
                ->name('structure');

            Route::get($s('products'), [ProductController::class, 'index'])
                ->name('products');

            Route::get($s('products') . '/{product}', [ProductController::class, 'show'])
                ->name('product');

            Route::get($s('services'), [PageController::class, 'services'])
                ->name('services');

            Route::get($s('gallery'), [PageController::class, 'gallery'])
                ->name('gallery');

            Route::get($s('articles'), [ArticleController::class, 'index'])
                ->name('articles');

            Route::get($s('articles') . '/{article}', [ArticleController::class, 'show'])
                ->name('article');

            Route::get($s('clients'), [PageController::class, 'clients'])
                ->name('clients');

            Route::get($s('clients') . '/{province}/{area}', [PageController::class, 'clientArea'])
                ->where([
                    'province' => '[a-z0-9-]+',
                    'area' => '[a-z0-9-]+',
                ])
                ->name('client-area');

            Route::get($s('contact'), [PageController::class, 'contact'])
                ->name('contact');
        });
}

Route::get('sitemap.xml', SitemapController::class)
    ->name('sitemap');

$legacy = [
    'sejarah' => '/id/sejarah',
    'visi-misi' => '/id/visi-misi',
    'struktur' => '/id/struktur',
    'tentang-kami' => '/id/sejarah',
    'layanan' => '/id/layanan',
    'galeri' => '/id/galeri',
    'artikel' => '/id/artikel',
    'klien' => '/id/klien',
    'kontak' => '/id/kontak',
    'kubus-apung' => '/id/produk/kubus-apung',
    'perahu-atlit' => '/id/produk/perahu-atlit',
    'dragon-boat' => '/id/produk/dragon-boat',
    'speed-boat' => '/id/produk/speed-boat',
    'perahu-wisata' => '/id/produk/perahu-wisata',
    'tempat-sampah' => '/id/produk/tempat-sampah',
];

foreach ($legacy as $from => $to) {
    Route::redirect($from, $to, 301);
}

Route::get('{slug}', function (string $slug) {
    $article = Article::query()
        ->where('slug->id', $slug)
        ->first();

    abort_unless($article, 404);

    return redirect()->route('id.article', $article, 301);
})->where('slug', '[a-z0-9-]+');
