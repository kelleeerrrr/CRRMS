<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use App\Models\ActivityLog;
use App\Models\AuditTrail;
use App\Policies\ActivityLogPolicy;
use App\Policies\AuditTrailPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::component('app-layout', \App\View\Components\AppLayout::class);
        
        Gate::policy(ActivityLog::class, ActivityLogPolicy::class);
        Gate::policy(AuditTrail::class, AuditTrailPolicy::class);
    }
}
