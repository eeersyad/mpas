<?php

namespace App\Providers;

use App\Models\StatusAset;
use App\Models\TetapanPenyelenggaraan;
use App\Support\Akses;
use App\Support\MenuSidebar;
use Illuminate\Support\Facades\Gate;
use App\Support\Peranan;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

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
        Schema::defaultStringLength(191);

        Paginator::useBootstrapFive();

        // Masa relatif dalam Bahasa Melayu, contoh "16 jam yang lalu"
        Carbon::setLocale('ms');

        // Nama peranan tersedia dalam semua view sebagai $namaPeranan
        View::share('namaPeranan', Peranan::NAMA);

        // Senarai status premis & status tanah (dari Tetapan > Status Aset), dikunci ikut kod
        View::composer(['bangunan.*', 'tanah.*', 'laporan.*', 'pdf.*'], function ($view): void {
            $view->with([
                'senaraiStatusPremis' => StatusAset::semua('BANGUNAN'),
                'senaraiStatusTanah' => StatusAset::semua('TANAH'),
            ]);
        });

        // Pilihan muat turun: PDF pemeriksaan hanya untuk pengguna yang ada akses penyelenggaraan
        View::composer(['pdf._pilihan-muat-turun', 'pdf._item-muat-turun-apl'], function ($view): void {
            $view->with('bolehMuatTurunPemeriksaan', TetapanPenyelenggaraan::bolehLihat(auth()->user()));
        });

        // Proses queue berjalan lama: kosongkan cache status sebelum setiap job supaya tetapan terkini digunakan
        Queue::before(function (): void {
            StatusAset::lupakanCache();
            Akses::lupakanCache();
        });

        // Kebenaran Akses Pengguna boleh disemak dengan @can('bangunan.ubah') dalam view
        Gate::before(function ($user, string $kebenaran) {
            if (Akses::wujud($kebenaran) || str_ends_with($kebenaran, '.*')) {
                return Akses::boleh($user, $kebenaran);
            }

            return null;
        });

        // Data layout utama: pengguna semasa dan menu sidebar
        View::composer('layouts.utama', function ($view): void {
            $view->with([
                'user' => auth()->user(),
                'menu' => MenuSidebar::senarai(),
            ]);
        });

        // Had cubaan log masuk.
        // 1) 10 seminit bagi setiap gabungan nama pengguna + IP (halang teka kata laluan).
        // 2) 100 seminit bagi setiap IP (halang serangan besar-besaran),
        //    cukup longgar untuk ramai pengguna berkongsi satu Wi-Fi atau IP awam.
        RateLimiter::for('login', function (Request $request) {
            $pengguna = Str::lower((string) $request->input('usr_name'));

            return [
                Limit::perMinute(10)->by('login-pengguna:' . $pengguna . '|' . $request->ip()),
                Limit::perMinute(100)->by('login-ip:' . $request->ip()),
            ];
        });
    }
}