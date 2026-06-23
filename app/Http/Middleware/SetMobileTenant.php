<?php

namespace App\Http\Middleware;

use App\Support\Tenancy;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mobile tenancy resolver.
 *
 * The native app bundles a single Laravel runtime, so there is no subdomain to
 * key the tenant off (unlike the web panels). Instead we derive the active
 * mosque from the authenticated user's mosque_id. Platform super-admins have no
 * mosque and operate cross-tenant, so the tenant is left unset for them.
 */
class SetMobileTenant
{
    public function __construct(protected Tenancy $tenancy) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->is_super_admin && $user->mosque) {
            $this->tenancy->set($user->mosque);
        }

        return $next($request);
    }
}
