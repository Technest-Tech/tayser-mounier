<?php

namespace App\Http\Middleware;

use App\Support\SiteSections;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Route guard for tabs the admin can hide from Settings (`section:articles`).
 * Hidden → 404 for visitors; admins still get through, with a notice, so they
 * can preview a section before switching it on.
 */
class EnsureSectionVisible
{
    public function handle(Request $request, Closure $next, string $section): Response
    {
        if (! SiteSections::visible($section)) {
            abort_unless($request->user()?->isAdmin(), 404);

            view()->share('hiddenSectionPreview', true);
        }

        return $next($request);
    }
}
