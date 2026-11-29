<div>
    @if ($sent)
        <div class="card p-8 text-center">
            <span class="mx-auto grid size-12 place-items-center rounded-full bg-success/10 text-success">
                <x-heroicon-o-check class="size-6" aria-hidden="true" />
            </span>
            <p class="mt-4 font-display text-lg font-semibold text-ink">{{ __('ui.form.success') }}</p>
            <a href="{{ wa_link() }}" class="btn btn-wa mt-6" target="_blank" rel="noopener noreferrer">
                {{ __('ui.cta.consult') }}
            </a>
        </div>
    @else
        <form wire:submit="submit" class="card p-6 md:p-8" novalidate>
            <h2 class="font-display text-xl font-semibold text-ink">{{ __('ui.form.title') }}</h2>
            <p class="mt-2 text-sm text-muted">{{ __('ui.form.lead') }}</p>

            @if ($errors->any())
                <p class="mt-4 rounded-lg bg-danger/10 px-4 py-3 text-sm text-danger" role="alert">
                    {{ __('ui.form.error') }}
                </p>
            @endif

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="qf-name" class="mb-1.5 block text-sm font-medium text-ink">
                        {{ __('ui.form.name') }} <span class="text-primary-600">*</span>
                    </label>
                    <input
                        id="qf-name"
                        type="text"
                        wire:model="name"
                        autocomplete="name"
                        placeholder="{{ __('ui.form.name_placeholder') }}"
                        @class(['w-full rounded-lg border px-3.5 py-2.5 text-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-100', 'border-danger' => $errors->has('name'), 'border-line' => ! $errors->has('name')])
                    >
                    @error('name') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="qf-phone" class="mb-1.5 block text-sm font-medium text-ink">
                        {{ __('ui.form.phone') }} <span class="text-primary-600">*</span>
                    </label>
                    <input
                        id="qf-phone"
                        type="tel"
                        wire:model="phone"
                        autocomplete="tel"
                        inputmode="tel"
                        placeholder="{{ __('ui.form.phone_placeholder') }}"
                        @class(['w-full rounded-lg border px-3.5 py-2.5 text-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-100', 'border-danger' => $errors->has('phone'), 'border-line' => ! $errors->has('phone')])
                    >
                    @error('phone') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="qf-email" class="mb-1.5 block text-sm font-medium text-ink">
                        {{ __('ui.form.email') }} <span class="text-xs font-normal text-muted">({{ __('ui.form.optional') }})</span>
                    </label>
                    <input
                        id="qf-email"
                        type="email"
                        wire:model="email"
                        autocomplete="email"
                        placeholder="{{ __('ui.form.email_placeholder') }}"
                        @class(['w-full rounded-lg border px-3.5 py-2.5 text-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-100', 'border-danger' => $errors->has('email'), 'border-line' => ! $errors->has('email')])
                    >
                    @error('email') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="qf-company" class="mb-1.5 block text-sm font-medium text-ink">
                        {{ __('ui.form.company') }} <span class="text-xs font-normal text-muted">({{ __('ui.form.optional') }})</span>
                    </label>
                    <input
                        id="qf-company"
                        type="text"
                        wire:model="company"
                        autocomplete="organization"
                        placeholder="{{ __('ui.form.company_placeholder') }}"
                        class="w-full rounded-lg border border-line px-3.5 py-2.5 text-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-100"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="qf-product" class="mb-1.5 block text-sm font-medium text-ink">
                        {{ __('ui.form.product') }} <span class="text-xs font-normal text-muted">({{ __('ui.form.optional') }})</span>
                    </label>
                    <select
                        id="qf-product"
                        wire:model="product"
                        class="w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-100"
                    >
                        <option value="">{{ __('ui.form.product_placeholder') }}</option>
                        @foreach ($products as $item)
                            <option value="{{ $item->getTranslation('name', app()->getLocale()) }}">
                                {{ $item->getTranslation('name', app()->getLocale()) }}
                            </option>
                        @endforeach
                        <option value="{{ __('ui.form.product_other') }}">{{ __('ui.form.product_other') }}</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="qf-message" class="mb-1.5 block text-sm font-medium text-ink">
                        {{ __('ui.form.message') }} <span class="text-primary-600">*</span>
                    </label>
                    <textarea
                        id="qf-message"
                        wire:model="message"
                        rows="4"
                        placeholder="{{ __('ui.form.message_placeholder') }}"
                        @class(['w-full rounded-lg border px-3.5 py-2.5 text-sm outline-none transition focus:border-primary-500 focus:ring-2 focus:ring-primary-100', 'border-danger' => $errors->has('message'), 'border-line' => ! $errors->has('message')])
                    ></textarea>
                    @error('message') <p class="mt-1.5 text-xs text-danger">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="hidden" aria-hidden="true">
                <label for="qf-website">Website</label>
                <input id="qf-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-muted">{{ __('ui.form.privacy') }}</p>
                <button type="submit" class="btn btn-primary shrink-0" wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">{{ __('ui.cta.send') }}</span>
                    <span wire:loading wire:target="submit">...</span>
                </button>
            </div>
        </form>
    @endif
</div>
