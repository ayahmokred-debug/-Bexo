<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthToast
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            session(['url.intended' => $request->fullUrl()]);
            return redirect('/')
                ->with('toast_error', 'يجب تسجيل الدخول لفتح هذا التبويب')
                ->with('redirect_to_login', true);
        }
        return $next($request);
    }
}
