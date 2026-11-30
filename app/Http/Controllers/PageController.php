<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function history()
    {
        return view('pages.history');
    }

    public function vision()
    {
        return view('pages.vision');
    }

    public function structure()
    {
        return view('pages.structure');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'items' => GalleryItem::orderBy('sort_order')->get(),
            'categories' => config('randoan.gallery_categories'),
        ]);
    }

    public function clients()
    {
        return view('pages.clients', [
            'regions' => config('randoan.client_regions'),
        ]);
    }

    public function clientArea(string $province, string $area)
    {
        $locale = app()->getLocale();
        $regions = config('randoan.client_regions');

        $region = collect($regions)->first(fn (array $r) => Str::slug($r['province']['id']) === $province);
        abort_unless($region, 404);

        $areaName = collect($region['areas'])->first(fn (string $a) => Str::slug($a) === $area);
        abort_unless($areaName, 404);

        $docs = config("client_docs.{$province}.{$area}");

        return view('pages.client-area', [
            'region' => $region,
            'areaName' => $areaName,
            'provinceName' => $region['province'][$locale],
            'provinceSlug' => $province,
            'areaSlug' => $area,
            'docs' => $docs,
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}