<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LanguageController extends Controller
{
    // خاصة بلوحة تحكم الويب (Blade)
    public function switch(string $locale): RedirectResponse
    {
        if (in_array($locale, SetLocale::AVAILABLE_LOCALES)) {
            session(['locale' => $locale]);
        }

        return back();
    }

    // خاصة بتطبيق الفلاتر (API) لتحديث لغة المستخدم في قاعدة البيانات
    public function updateApiLocale(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(SetLocale::AVAILABLE_LOCALES)],
        ]);

        $user = $request->user();
        $user->update([
            'locale' => $validated['locale'],
        ]);

        // ضبط لغة التطبيق الحالية فوراً لترجمة رسالة الرد باللغة الجديدة
        app()->setLocale($validated['locale']);

        return response()->json([
            'message' => __('app.language_updated'),
            'locale' => $user->locale,
        ], 200);
    }
}
