<?php

namespace App\Providers;

use App\Services\WhatsAppService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('whatsapp', function () {
            return new WhatsAppService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['organization.peserta.*', 'layouts.app'], function ($view) {
        if (Auth::check()) {
            $count = User::whereHas('memberOfOrganizations', function($q) {
                $q->where('admin_id', Auth::id())->where('status', 'pending');
            })->count();
            $view->with('pendingCount', $count);
        }
    });
    }
}
