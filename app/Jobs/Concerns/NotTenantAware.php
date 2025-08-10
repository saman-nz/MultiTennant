<?php

namespace App\Jobs\Concerns;

trait NotTenantAware
{
    public ?string $tenantId = null;
}
