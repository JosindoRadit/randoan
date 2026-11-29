<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['kubus-apung', 'Dermaga apung dari kubus HDPE', 'Floating dock built from HDPE cubes'],
            ['kubus-apung', 'Jembatan apung penghubung dermaga', 'Floating bridge connecting two docks'],
            ['kubus-apung', 'Platform apung untuk kegiatan wisata', 'Floating platform for tourism activities'],
            ['kubus-apung', 'Keramba apung', 'Floating fish cage'],
            ['perahu', 'Perahu naga wisata', 'Tourism dragon boat'],
            ['perahu', 'Speed boat fiberglass', 'Fibreglass speed boat'],
            ['perahu', 'Perahu atlit rowing scull', 'Rowing scull athlete boat'],
            ['perahu', 'Canoe double', 'Canoe double'],
            ['wisata', 'Paket wisata mangrove Cilacap', 'Cilacap mangrove tour package'],
            ['wisata', 'Kayak wisata di perairan tenang', 'Tourism kayak on calm water'],
            ['proyek', 'Pemasangan kubus apung di lokasi proyek', 'Floating cube installation on site'],
            ['proyek', 'Pengiriman perahu ke pelanggan', 'Boat delivery to customer'],
        ];

        foreach ($items as $i => [$category, $id, $en]) {
            GalleryItem::updateOrCreate(
                ['image' => '/images/gallery/galeri-'.($i + 1).'.jpg'],
                [
                    'title' => ['id' => $id, 'en' => $en],
                    'alt' => ['id' => $id, 'en' => $en],
                    'category' => $category,
                    'sort_order' => $i + 1,
                ]
            );
        }
    }
}
