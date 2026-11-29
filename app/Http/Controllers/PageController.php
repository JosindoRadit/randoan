<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;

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

    public function contact()
    {
        return view('pages.contact');
    }
}
