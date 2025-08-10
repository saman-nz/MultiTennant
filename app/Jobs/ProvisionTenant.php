<?php

namespace App\Jobs;

use App\Models\Tenant;
use App\Models\OnboardingSession;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Jobs\Concerns\NotTenantAware; // our own version

class ProvisionTenant implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, NotTenantAware;

    protected $onboardingSession;

    public function __construct(OnboardingSession $onboardingSession)
    {
        $this->onboardingSession = $onboardingSession;
    }

    public function handle()
    {
        $tenant = Tenant::create([
            'id' => $this->onboardingSession->subdomain,
            'domain' => "{$this->onboardingSession->subdomain}.myapp.test",
            'database' => "tenant_{$this->onboardingSession->subdomain}",
        ]);

        DB::statement("CREATE DATABASE IF NOT EXISTS `tenant_{$this->onboardingSession->subdomain}`");

        config(['database.connections.tenant.database' => "tenant_{$this->onboardingSession->subdomain}"]);
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => '/database/migrations/tenant',
            '--force' => true,
        ]);

        DB::connection('tenant')->table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@' . $tenant->id . '.com',
            'password' => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
