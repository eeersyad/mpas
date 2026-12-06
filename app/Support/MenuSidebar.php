<?php

namespace App\Support;

final class MenuSidebar
{
    /**
     * Senarai menu sidebar (desktop dan telefon).
     * Untuk tambah menu baharu, tambah satu entri di sini sahaja.
     * 'boleh' ditentukan oleh Tetapan > Akses Pengguna.
     */
    public static function senarai(): array
    {
        $user = auth()->user();

        return [
            [
                'label' => 'Dashboard',
                'boleh' => true,
                'icon' => 'bi-grid-1x2-fill',
                'url' => route('dashboard'),
                'active' => request()->routeIs('dashboard'),
            ],
            [
                'label' => 'Aset Bangunan',
                'boleh' => Akses::boleh($user, 'bangunan.lihat'),
                'icon' => 'bi-buildings-fill',
                'url' => route('bangunan.index'),
                'active' => request()->routeIs('bangunan.*'),
            ],
            [
                'label' => 'Aset Tanah',
                'boleh' => Akses::boleh($user, 'tanah.lihat'),
                'icon' => 'bi-map-fill',
                'url' => route('tanah.index'),
                'active' => request()->routeIs('tanah.*'),
            ],
            [
                'label' => 'Aduan',
                'boleh' => Akses::boleh($user, 'aduan.lihat'),
                'icon' => 'bi-clipboard2-pulse-fill',
                'url' => route('aduan.index'),
                'active' => request()->routeIs('aduan.*'),
            ],
            [
                'label' => 'Pengguna',
                'boleh' => $user?->usr_level === 'SYSTEM',
                'icon' => 'bi-people-fill',
                'url' => route('pengguna.index'),
                'active' => request()->routeIs('pengguna.*'),
            ],
            [
                'label' => 'Kod QR',
                'boleh' => Akses::boleh($user, 'kodqr.lihat'),
                'icon' => 'bi-qr-code',
                'url' => route('kodqr.index'),
                'active' => request()->routeIs('kodqr.*'),
            ],
            [
                'label' => 'Laporan',
                'boleh' => Akses::boleh($user, 'laporan.*'),
                'icon' => 'bi-bar-chart-line-fill',
                'url' => route('laporan.index'),
                'active' => request()->routeIs('laporan.*'),
            ],
            [
                'label' => 'Tetapan',
                'boleh' => $user?->usr_level === 'SYSTEM',
                'icon' => 'bi-gear-fill',
                'url' => route('tetapan.index'),
                'active' => request()->routeIs('tetapan.*'),
            ],
        ];
    }
}
