<?php

use Illuminate\Support\Facades\File;

$terms = ['coolzino', 'aviator', 'non gamstop casino', 'olimp bet', 'chicken road'];
$directories = ['resources/views', 'lang', 'config', 'database/seeders'];

test('no injected casino spam remains in source', function () use ($terms, $directories) {
    foreach ($directories as $directory) {
        foreach (File::allFiles(base_path($directory)) as $file) {
            $contents = File::get($file->getPathname());

            foreach ($terms as $term) {
                expect(stripos($contents, $term))->toBeFalse();
            }
        }
    }
});

test('rendered pages contain no injected casino spam', function () use ($terms) {
    foreach (['/id', '/en', '/id/sejarah', '/id/visi-misi', '/id/kontak'] as $path) {
        $html = $this->get($path)->assertOk()->getContent();

        foreach ($terms as $term) {
            expect(stripos($html, $term))->toBeFalse();
        }
    }
});
