<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

it('renders a 6-digit numeric otp input with one-time-code autocomplete by default', function () {
    $html = Blade::render('<x-lazy::otp-input name="otp" label="Verification code" />');

    expect($html)
        ->toContain('data-lazy-otp')
        ->toContain('data-length="6"')
        ->toContain('data-type="numeric"')
        ->toContain('name="otp"')
        ->toContain('autocomplete="one-time-code"')
        ->toContain('Digit 1 of 6')
        ->toContain('Digit 6 of 6');
});

it('renders separator, alphanumeric uppercase, and masked pin variants', function () {
    $alphaHtml = Blade::render('<x-lazy::otp-input name="code" type="alphanumeric" uppercase length="6" separator-at="3" value="ab12cd" />');

    expect($alphaHtml)
        ->toContain('data-type="alphanumeric"')
        ->toContain('data-uppercase="true"')
        ->toContain('value="AB12CD"')
        ->toContain('>-</span>');

    $pinHtml = Blade::render('<x-lazy::otp-input name="pin" length="4" mask variant="filled" />');

    expect($pinHtml)
        ->toContain('data-length="4"')
        ->toContain('type="password"');
});

it('automatically resolves Laravel validation errors for otp-input', function () {
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag(['otp' => ['The verification code is invalid.']]));
    View::share('errors', $errors);

    try {
        $html = Blade::render('<x-lazy::otp-input name="otp" label="Code" />');

        expect($html)
            ->toContain('aria-invalid="true"')
            ->toContain('The verification code is invalid.');
    } finally {
        View::share('errors', new ViewErrorBag);
    }
});

it('serves the otp-input documentation page successfully', function () {
    $this->get('/docs/input/otp-input')
        ->assertOk()
        ->assertSee('OTP Input')
        ->assertSee('lazy-otp-complete')
        ->assertSee('LazyOtpInput');
});
