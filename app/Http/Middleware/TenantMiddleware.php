<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Super admin can see everything
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }

        // Regular users can only see their company data
        if ($user && $user->company_id) {
            // Store company_id in session for easy access
            session(['tenant_company_id' => $user->company_id]);
        }

        return $next($request);
    }
}
