<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Cache;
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
            // Lewati query footer pada halaman pengelola (header/footer disembunyikan).
            if (request()->routeIs('pengelola.*')) {
                return;
            }

            // Cache data footer sebagai array biasa agar kompatibel dengan serializable_classes = false (Laravel 13).
            $footerPrograms = Cache::remember('footer.programs.v2', now()->addMinutes(30), function () {
                return Program::select('nama_program', 'slug')
                    ->where('status', 'published')
                    ->orderBy('urutan')
                    ->take(3)
                    ->get()
                    ->map(fn (Program $program) => [
                        'nama_program' => $program->nama_program,
                        'slug' => $program->slug,
                    ])
                    ->values()
                    ->all();
            });

            $footerKontak = Cache::remember('footer.kontak.v2', now()->addMinutes(30), function () {
                $kontak = InformasiKontak::select('nomor_telepon', 'whatsapp', 'email', 'alamat')
                    ->first();

                return $kontak ? [
                    'nomor_telepon' => $kontak->nomor_telepon,
                    'whatsapp' => $kontak->whatsapp,
                    'email' => $kontak->email,
                    'alamat' => $kontak->alamat,
                ] : null;
            });

            $view->with([
                'footerPrograms' => $footerPrograms,
                'footerKontak' => $footerKontak,
            ]);
        });
    }
}
