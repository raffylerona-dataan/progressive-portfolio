<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortfolioOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->is_owner === true, 403, 'Only the portfolio owner can manage projects.');

        return $next($request);
    }
}
