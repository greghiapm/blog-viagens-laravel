<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** A conta de demonstração navega por todo o painel, mas não altera nada. */
class BlockDemoWrites
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isDemo() && ! $request->isMethodSafe()) {
            return back()->withInput($request->except(['cover', 'gallery', 'password']))
                ->with('warning', 'Esta é uma demonstração: você pode ver tudo, mas as alterações não são salvas.');
        }

        return $next($request);
    }
}
