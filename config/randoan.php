<?php

return [
    'brand' => 'Randoan',
    'email' => 'info@randoan.com',

    'locales' => ['id', 'en'],
    'default_locale' => 'id',
    'locale_labels' => ['id' => 'ID', 'en' => 'EN'],

    'whatsapp' => [
        [
            'key' => 'marketing_1',
            'label' => ['id' => 'Marketing 1', 'en' => 'Marketing 1'],
            'display' => '+62 812 1968 0647',
            'number' => '6281219680647',
        ],
        [
            'key' => 'marketing_2',
            'label' => ['id' => 'Marketing 2', 'en' => 'Marketing 2'],
            'display' => '+62 821 4880 8800',
            'number' => '6282148808800',
        ],
    ],

    'primary_whatsapp' => '6281219680647',

    'address' => [
        'id' => 'Jl. Raya Wanasri, Kemandoran, Jambusari, Kec. Jeruklegi, Kab. Cilacap, Jawa Tengah 53252',
        'en' => 'Jl. Raya Wanasri, Kemandoran, Jambusari, Jeruklegi District, Cilacap Regency, Central Java 53252, Indonesia',
    ],

    'maps_link' => 'https://maps.app.goo.gl/wm1Mo79sRHohsrap6',
    'maps_embed' => 'https://www.google.com/maps?q=Jl.+Raya+Wanasri,+Kemandoran,+Jambusari,+Jeruklegi,+Cilacap,+Jawa+Tengah+53252&output=embed',

    'social' => [
        'instagram' => 'https://www.instagram.com/randoan_indonesia',
        'facebook' => 'https://www.facebook.com/profile.php?id=61571492888584',
    ],

    'packages' => [
        [
            'code' => '01',
            'name' => 'Enjoy',
            'price' => 8000000,
            'includes' => [
                'id' => ['Paket wisata', '2 unit kayak single'],
                'en' => ['Tour package', '2 single kayaks'],
            ],
        ],
        [
            'code' => '02',
            'name' => 'Fun',
            'price' => 9000000,
            'includes' => [
                'id' => ['Paket wisata', '2 unit kayak single', '1 unit speed boat'],
                'en' => ['Tour package', '2 single kayaks', '1 speed boat'],
            ],
        ],
        [
            'code' => '03',
            'name' => 'Happy',
            'price' => 10000000,
            'includes' => [
                'id' => ['Paket wisata', '2 unit kayak single', '1 unit speed boat', '1 unit jetski'],
                'en' => ['Tour package', '2 single kayaks', '1 speed boat', '1 jet ski'],
            ],
        ],
    ],

    'service_steps' => [
        ['title' => ['id' => 'Konsultasi', 'en' => 'Consultation'], 'body' => ['id' => 'Ceritakan kebutuhan dan lokasi Anda. Tim kami membantu memilih produk dan konfigurasi yang tepat.', 'en' => 'Tell us your needs and site. Our team helps you choose the right product and configuration.']],
        ['title' => ['id' => 'Penawaran', 'en' => 'Quotation'], 'body' => ['id' => 'Kami menyusun penawaran tertulis berisi spesifikasi, jumlah unit, dan estimasi jadwal.', 'en' => 'We prepare a written quotation with specifications, quantities, and an estimated schedule.']],
        ['title' => ['id' => 'Produksi', 'en' => 'Production'], 'body' => ['id' => 'Produksi dilakukan di fasilitas kami di Cilacap sesuai spesifikasi yang disepakati.', 'en' => 'Production runs at our Cilacap facility to the agreed specifications.']],
        ['title' => ['id' => 'Pengiriman & Instalasi', 'en' => 'Delivery & Installation'], 'body' => ['id' => 'Kami mengirim dan membantu pemasangan, termasuk panduan perakitan untuk tim di lokasi.', 'en' => 'We deliver and assist with installation, including assembly guidance for your on-site team.']],
    ],

    'application_tags' => [
        'dermaga' => ['id' => 'Dermaga apung', 'en' => 'Floating dock'],
        'jembatan' => ['id' => 'Jembatan apung', 'en' => 'Floating bridge'],
        'keramba' => ['id' => 'Keramba apung', 'en' => 'Floating fish cage'],
        'kolam' => ['id' => 'Kolam renang apung', 'en' => 'Floating pool'],
        'rumah' => ['id' => 'Rumah / vila apung', 'en' => 'Floating house / villa'],
        'restoran' => ['id' => 'Restoran apung', 'en' => 'Floating restaurant'],
        'rescue' => ['id' => 'Perahu rescue', 'en' => 'Rescue boat'],
        'platform' => ['id' => 'Platform apung', 'en' => 'Floating platform'],
        'tenda' => ['id' => 'Tenda darurat apung', 'en' => 'Floating emergency tent'],
    ],

    'client_regions' => [
        [
            'province' => ['id' => 'Banten', 'en' => 'Banten'],
            'areas' => ['Kab. Serang', 'Kab. Lebak'],
        ],
        [
            'province' => ['id' => 'Jawa Barat', 'en' => 'West Java'],
            'areas' => ['Kota Depok', 'Kab. Bandung Barat', 'Kab. Indramayu', 'Kab. Karawang', 'Kab. Bekasi', 'Kota Bekasi', 'Kab. Pangandaran', 'Kab. Subang', 'Kab. Purwakarta', 'Kab. Garut'],
        ],
        [
            'province' => ['id' => 'Jawa Tengah', 'en' => 'Central Java'],
            'areas' => ['Kab. Cilacap', 'Kab. Jepara', 'Kab. Banyumas', 'Kab. Pati', 'Kota Tegal', 'Kab. Blora', 'Kota Semarang', 'Kab. Demak', 'Kab. Pekalongan', 'Kab. Pemalang', 'Kab. Batang', 'Kab. Kebumen'],
        ],
        [
            'province' => ['id' => 'Yogyakarta', 'en' => 'Yogyakarta'],
            'areas' => ['Kab. Bantul', 'Kab. Sleman', 'Kab. Kulon Progo'],
        ],
        [
            'province' => ['id' => 'Jawa Timur', 'en' => 'East Java'],
            'areas' => ['Kab. Mojokerto', 'Kab. Pasuruan', 'Kab. Sidoarjo', 'Kab. Probolinggo'],
        ],
        [
            'province' => ['id' => 'DKI Jakarta', 'en' => 'Jakarta'],
            'areas' => [],
        ],
        [
            'province' => ['id' => 'Sumatra Utara', 'en' => 'North Sumatra'],
            'areas' => ['Kab. Asahan', 'Kota Medan (Belawan)'],
        ],
        [
            'province' => ['id' => 'Aceh', 'en' => 'Aceh'],
            'areas' => ['Kab. Aceh Besar', 'Kota Lhokseumawe'],
        ],
        [
            'province' => ['id' => 'Riau', 'en' => 'Riau'],
            'areas' => ['Kab. Kuantan Singingi', 'Kab. Kampar'],
        ],
        [
            'province' => ['id' => 'Jambi', 'en' => 'Jambi'],
            'areas' => ['Kab. Batanghari', 'Jabung Barat'],
        ],
        [
            'province' => ['id' => 'Lampung', 'en' => 'Lampung'],
            'areas' => ['Kab. Lampung Timur', 'Kab. Pesawaran'],
        ],
        [
            'province' => ['id' => 'Nusa Tenggara Barat', 'en' => 'West Nusa Tenggara'],
            'areas' => ['Kota Bima'],
        ],
        [
            'province' => ['id' => 'Papua', 'en' => 'Papua'],
            'areas' => [],
        ],
    ],

    'gallery_categories' => [
        'kubus-apung' => ['id' => 'Kubus Apung', 'en' => 'Floating Cube'],
        'perahu' => ['id' => 'Perahu', 'en' => 'Boats'],
        'wisata' => ['id' => 'Wisata', 'en' => 'Tourism'],
        'proyek' => ['id' => 'Proyek', 'en' => 'Projects'],
    ],
];
