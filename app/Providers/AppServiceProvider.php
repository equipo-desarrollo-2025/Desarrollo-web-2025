<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use App\Models\Activity;
use App\Models\WorkPlan;
use App\Observers\ActivityObserver;
use App\Policies\WorkPlanPolicy;
use App\Policies\ActivityPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        WorkPlan::class => WorkPlanPolicy::class,
        Activity::class => ActivityPolicy::class,
        // Puedes agregar más policies aquí
    ];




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
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super-admin') ? true : null;
        });

        Gate::policy(WorkPlan::class, WorkPlanPolicy::class);
        Activity::observe(ActivityObserver::class);

    }




}
