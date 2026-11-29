<?php

use App\Livewire\QuotationForm;
use App\Models\Inquiry;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;

beforeEach(function () {
    RateLimiter::clear('inquiry:'.request()->ip());
});

test('a valid quotation is stored', function () {
    Livewire::test(QuotationForm::class)
        ->set('name', 'Nama Uji')
        ->set('phone', '081234567890')
        ->set('message', 'Kami membutuhkan kubus apung untuk dermaga.')
        ->call('submit')
        ->assertSet('sent', true)
        ->assertHasNoErrors();

    expect(Inquiry::count())->toBe(1)
        ->and(Inquiry::first()->source)->toBe('quotation_form');
});

test('an invalid phone number is rejected', function () {
    Livewire::test(QuotationForm::class)
        ->set('name', 'Nama Uji')
        ->set('phone', 'abc')
        ->set('message', 'Kami membutuhkan kubus apung untuk dermaga.')
        ->call('submit')
        ->assertHasErrors('phone');

    expect(Inquiry::count())->toBe(0);
});

test('a filled honeypot suppresses the save', function () {
    Livewire::test(QuotationForm::class)
        ->set('name', 'Nama Uji')
        ->set('phone', '081234567890')
        ->set('message', 'Kami membutuhkan kubus apung untuk dermaga.')
        ->set('website', 'https://spam.example')
        ->call('submit')
        ->assertSet('sent', true);

    expect(Inquiry::count())->toBe(0);
});
