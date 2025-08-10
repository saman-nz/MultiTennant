<?php

namespace App;

use Spatie\Multitenancy\Models\Tenant;
use Spatie\Multitenancy\TenantFinder\TenantFinder;

class SubdomainTenantFinder extends TenantFinder
{
    public function findForRequest(\Illuminate\Http\Request $request): ?Tenant
    {
        $host = $request->getHost(); // e.g., dolorenon.myapp.test
        $parts = explode('.', $host);
        $subdomain = $parts[0] ?? null;

        // Skip landlord or root
        if (in_array($subdomain, ['myapp', 'landlord']) || !$subdomain) {
            return null;
        }

        return Tenant::where('id', $subdomain)->first();
    }
}
