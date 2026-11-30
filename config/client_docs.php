<?php

return [
    // Format: '{slug-provinsi}' => ['{slug-kota}' => [...], ...]
    // slug-provinsi = Str::slug($region['province']['id'])   contoh: 'jawa-tengah'
    // slug-kota     = Str::slug($area)                       contoh: 'kab-cilacap'
    //
    // Kota yang belum ada di sini akan otomatis tampil "Segera hadir".

    'jawa-tengah' => [
        'kab-cilacap' => [
            'client' => [
                'id' => 'Pemerintah Kabupaten Cilacap',
                'en' => 'Government of Cilacap Regency',
            ],
            'product' => [
                'id' => 'Kubus Apung HDPE 50×50 — Dermaga Apung',
                'en' => 'HDPE Floating Cube 50×50 — Floating Dock',
            ],
            'year' => 2024,
            'photo' => 'images/clients/cilacap-dermaga.jpg',
            'description' => [
                'id' => 'Pemasangan dermaga apung di pesisir Cilacap menggunakan kubus apung HDPE produksi Randoan.',
                'en' => 'Floating dock installation on the Cilacap coast using Randoan-produced HDPE cubes.',
            ],
        ],
    ],

    'jawa-barat' => [
        'kab-pangandaran' => [
            'client' => [
                'id' => 'Dinas Pariwisata Kabupaten Pangandaran',
                'en' => 'Tourism Office of Pangandaran Regency',
            ],
            'product' => [
                'id' => 'Dermaga Apung HDPE — Wahana Wisata Pantai',
                'en' => 'HDPE Floating Dock — Beach Tourism Facility',
            ],
            'year' => 2024,
            'photo' => 'images/clients/pangandaran-dermaga.png',
            'description' => [
                'id' => 'Pemasangan dermaga apung untuk wahana wisata di pesisir Pangandaran, Jawa Barat. Konfigurasi kubus HDPE disesuaikan dengan pasang surut dan aktivitas wisatawan.',
                'en' => 'Floating dock installation for tourism activities on the Pangandaran coast, West Java. HDPE cube configuration is adjusted to tides and visitor activity.',
            ],
        ],
    ],
];