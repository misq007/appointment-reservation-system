<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('appointments.index'));

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'bg'])) {
        session(['locale' => $locale]);
    }

    return redirect()->back();
})->name('lang.switch');

});
