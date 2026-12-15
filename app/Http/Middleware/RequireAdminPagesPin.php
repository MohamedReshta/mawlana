<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAdminPagesPin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('admin_pages_pin_user_id') === $request->user()->id) {
            return $next($request);
        }

        $request->session()->put('admin_pages_pin_intended', $request->getRequestUri());

        if (! config('security.admin_pages_pin_hash')) {
            abort(503, 'Admin page PIN is not configured.');
        }

        return response()->view('admin.pin');
    }
}
