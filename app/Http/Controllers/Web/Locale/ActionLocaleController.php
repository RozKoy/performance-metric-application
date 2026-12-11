<?php

namespace App\Http\Controllers\Web\Locale;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cookie;

class ActionLocaleController extends Controller
{
    /**
     * Store the selected language.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'string', Rule::in(array_keys(config('localization.supported')))],
        ]);

        $locale = $validated['locale'];

        $request->session()->put('locale', $locale);

        Cookie::queue(Cookie::make(
            config('localization.cookie'),
            $locale,
            (int) config('localization.cookie_lifetime'),
        ));

        app()->setLocale($locale);

        return back()->with('status', __('message.common.language_updated'));
    }
}
