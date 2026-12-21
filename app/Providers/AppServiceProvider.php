<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Program;
use App\Models\InformasiKontak;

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
        View::composer('layouts.app', function ($view) {
            // Tiga program untuk ditampilkan di footer.
            $footerPrograms = Program::where('status', 'published')
                ->orderBy('urutan')
                ->take(3)
                ->get();

            // Informasi kontak yayasan.
            $footerKontak = InformasiKontak::first();

            $view->with([
                'footerPrograms' => $footerPrograms,
                'footerKontak' => $footerKontak,
            ]);
        });
    }
}
