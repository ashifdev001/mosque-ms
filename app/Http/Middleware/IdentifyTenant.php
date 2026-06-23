<?php

namespace App\Http\Middleware;

use App\Models\Mosque;
use App\Support\Tenancy;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Resolves the tenant from the {mosque} subdomain route parameter, activates it
 * in the Tenancy singleton, and registers the subdomain as a default route
 * parameter so generated URLs stay on the tenant's domain.
 */
class IdentifyTenant
{
    public function __construct(protected Tenancy $tenancy) {}

    public function handle(Request $request, Closure $next): Response
    {
        $subdomain = $request->route('mosque');

        if ($subdomain) {
            $mosque = Mosque::where('subdomain', $subdomain)
                ->where('is_active', true)
                ->firstOrFail();

            $this->tenancy->set($mosque);

            // Keep all subsequent URL generation pinned to this subdomain so
            // Filament/route helpers don't drop the {mosque} parameter.
            URL::defaults(['mosque' => $subdomain]);
        }

        return $next($request);
    }
}
