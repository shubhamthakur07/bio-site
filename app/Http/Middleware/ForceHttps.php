<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
            // This line tells the request it's secure
            $request->server->set('HTTPS', 'on');
        }

        return $next($request);
    }
}
