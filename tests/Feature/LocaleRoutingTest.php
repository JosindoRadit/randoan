<?php

test('root redirects to a supported locale', function () {
    $this->withHeader('Accept-Language', 'id')->get('/')->assertRedirect(route('id.home'));
    $this->withHeader('Accept-Language', 'en')->get('/')->assertRedirect(route('en.home'));
});

test('each locale renders its own home copy', function () {
    $this->get('/id')->assertOk()->assertSee('Produksi perahu');
    $this->get('/en')->assertOk()->assertSee('Boat & watercraft manufacturing');
});

test('localized product and article routes resolve', function () {
    $this->seed();

    $this->get('/id/produk/kubus-apung')->assertOk();
    $this->get('/en/products/floating-cube')->assertOk();
});

test('legacy urls redirect permanently', function () {
    $this->get('/sejarah')
        ->assertStatus(301)
        ->assertLocation(route('id.history'));

    $this->get('/tentang-kami')
        ->assertStatus(301)
        ->assertLocation(route('id.history'));
});
