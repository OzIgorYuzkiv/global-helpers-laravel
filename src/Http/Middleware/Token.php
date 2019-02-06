<?php

namespace GlobalHelpers\Http\Middleware;

use Closure;
use GlobalHelpers\ResponseJson;

class Token
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if($request->get('token') != config('global-helpers.general.token'))
        {
            return ResponseJson::responseMiddlewareAuth();
        }
        return $next($request);
    }
}
