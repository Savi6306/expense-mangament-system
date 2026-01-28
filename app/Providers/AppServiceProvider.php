<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB; // ✅ यह line add करें
class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // ✅ Register custom admin middleware
        Route::aliasMiddleware(
            'admin',
            \App\Http\Middleware\AdminMiddleware::class
        );
         Route::middleware('web')
            ->group(base_path('routes/web.php'));
        // Disable ONLY_FULL_GROUP_BY for MySQL
        if (config('database.default') == 'mysql') {
            DB::statement("SET SESSION sql_mode=(SELECT REPLACE(@@sql_mode,'ONLY_FULL_GROUP_BY',''))");
        }
      
    }
   
    }

