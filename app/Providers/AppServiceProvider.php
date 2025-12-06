<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Ajuste;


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
        //
         // Compartir ajustes globalmente
    try {
        $ajustes = Ajuste::first();
    } catch (\Exception $e) {
        $ajustes = null;
    }

    view()->share('ajustes', $ajustes);
    }
}
