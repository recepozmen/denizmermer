<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\SiteSetting;
use App\Models\StockItem;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('tr');
        Paginator::useTailwind();

        View::composer('*', function ($view) {
            // One settings query per HTTP request, not one per nested Blade view.
            $attributes = request()->attributes;
            if (!$attributes->has('_site_view_settings')) {
                try { $settings = SiteSetting::pluck('value', 'key')->toArray(); }
                catch (\Throwable $e) { $settings = []; }
                $logo = \App\Support\BrandAssets::url($settings['logo_path'] ?? null);
                $attributes->set('_site_view_settings', ['siteSettings' => $settings, 'brandLogo' => $logo, 'brandFavicon' => \App\Support\BrandAssets::url($settings['favicon_path'] ?? null) ?? $logo]);
            }
            $view->with($attributes->get('_site_view_settings'));
        });

        View::composer('layouts.admin', function ($view) {
            try {
                $upcomingAppointments = Appointment::where('status', 'pending')
                    ->where('start_at', '<=', now()->addDays(2))
                    ->orderBy('start_at')
                    ->limit(8)
                    ->get();
                $lowStockCount = StockItem::where('is_active', true)
                    ->whereColumn('available_sqm', '<=', 'min_quantity')
                    ->count();
            } catch (\Throwable $e) {
                $upcomingAppointments = collect();
                $lowStockCount = 0;
            }
            $view->with('adminNotifications', $upcomingAppointments)
                 ->with('adminLowStockCount', $lowStockCount);
        });

        View::composer('layouts.app', function ($view) {
            $view->with('footerServices', \App\Models\Service::active()->orderBy('sort_order')->limit(6)->get());
        });
    }
}
