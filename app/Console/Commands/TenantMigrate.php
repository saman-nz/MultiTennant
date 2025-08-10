<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tenant;

class TenantMigrate extends Command
{
    protected $signature = 'tenants:migrate';
    protected $description = 'Run migrations for all tenants';

    public function handle()
    {
        foreach (Tenant::all() as $tenant) {
            tenancy()->initialize($tenant);
            $this->info("Migrating tenant: {$tenant->id}");
            \Artisan::call('migrate', [
                '--path' => 'database/migrations/tenant',
                '--database' => 'tenant'
            ]);
            tenancy()->end();
        }
        return Command::SUCCESS;
    }
}
