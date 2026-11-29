<?php

namespace App\Livewire;

use App\Models\Inquiry;
use App\Models\Product;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class QuotationForm extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $company = '';

    public string $product = '';

    public string $message = '';

    public string $website = '';

    public bool $sent = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+()\s-]+$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'product' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'phone.regex' => __('ui.form.phone_invalid'),
        ];
    }

    public function submit(): void
    {
        $key = 'inquiry:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('message', __('ui.form.too_many'));

            return;
        }

        $data = $this->validate();

        if ($this->website !== '') {
            $this->sent = true;

            return;
        }

        RateLimiter::hit($key, 600);

        Inquiry::create([
            ...$data,
            'locale' => app()->getLocale(),
            'source' => 'quotation_form',
        ]);

        $this->reset('name', 'phone', 'email', 'company', 'product', 'message');
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.quotation-form', [
            'products' => Product::published()->orderBy('sort_order')->get(),
        ]);
    }
}
