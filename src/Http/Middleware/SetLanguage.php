<?php

namespace Celke\Kole\Http\Middleware;

use Celke\Kole\Language;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The language picker of <x-kole::app-shell> (and of <x-kole::language-picker>): the link
 * ?kl-language=en keeps the choice in the session and comes back to the same page without the
 * parameter; on the next requests, the app's locale follows the choice.
 *
 * In the app (bootstrap/app.php): $middleware->web(append: \Celke\Kole\Http\Middleware\SetLanguage::class);
 * or on some routes: ->middleware('kole.language').
 */
class SetLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        $chosen = Language::normalize($request->query(Language::PARAM));
        if ($chosen !== null && $request->hasSession()) {
            $request->session()->put(Language::SESSION, $chosen);

            return redirect()->to($request->fullUrlWithoutQuery([Language::PARAM]));
        }

        $saved = $request->hasSession() ? Language::normalize($request->session()->get(Language::SESSION)) : null;
        if ($saved !== null) {
            app()->setLocale(Language::LOCALES[$saved]);
        }

        return $next($request);
    }
}
