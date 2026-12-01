<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;


class LanguageController extends Controller
{
    public function switch(string $locale) : RedirectResponse {
        if(in_array($locale, SetLocale::AVAILABLE_LOCALES)){
            session(['locale' => $locale]);
        }

        return back();
    }
}
