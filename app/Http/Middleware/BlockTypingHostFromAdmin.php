<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BlockTypingHostFromAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $typingDomain = config('app.typing_domain');
        $statementDomain = config('app.statement_domain');

        if (in_array(strtolower($request->getHost()), array_map('strtolower', array_filter([$typingDomain, $statementDomain])), true)) {
            abort(404);
        }

        return $next($request);
    }
}
