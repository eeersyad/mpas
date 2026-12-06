<?php

namespace App\Support;

use App\Models\AksesPengguna;
use App\Models\AksesPeranan;
use App\Models\User;

/**
 * Kawalan akses MPAS (Tetapan > Akses Pengguna).
 *
 * Dua lapis: kebenaran lalai ikut peranan, kemudian pengecualian ikut pengguna
 * (benarkan / tolak). SYSTEM sentiasa ada akses penuh.
 */
final class Akses
{
    public const TIADA = 'TIADA';
    public const LIHAT = 'LIHAT';
    public const UBAH = 'UBAH';

    public const TAHAP = [
        self::TIADA => 'Tiada',
        self::LIHAT => 'Lihat',
        self::UBAH => 'Lihat & Ubah',
    ];

    /**
     * Modul dan kebenarannya.
     * - tahap: modul guna Tiada / Lihat / Lihat & Ubah (kunci <modul>.lihat dan <modul>.ubah)
     * - asas: kebenaran tunggal Lihat (kunci <modul>.lihat), tanpa Ubah
     * - tambahan: kebenaran khas yang boleh ditanda
     */
    public const MODUL = [
        'bangunan' => [
            'label' => 'Aset Bangunan',
            'penerangan' => 'Senarai, butiran dan pendaftaran bangunan',
            'ikon' => 'bi-buildings-fill',
            'jenis' => 'tahap',
            'tambahan' => [
                'bangunan.pemeriksaan' => 'Isi pemeriksaan penyelenggaraan',
            ],
        ],
        'tanah' => [
            'label' => 'Aset Tanah',
            'penerangan' => 'Senarai, butiran dan pendaftaran tanah',
            'ikon' => 'bi-map-fill',
            'jenis' => 'tahap',
            'tambahan' => [],
        ],
        'kodqr' => [
            'label' => 'Kod QR',
            'penerangan' => 'Jana dan urus kod QR premis',
            'ikon' => 'bi-qr-code',
            'jenis' => 'tahap',
            'tambahan' => [],
        ],
        'aduan' => [
            'label' => 'Aduan',
            'penerangan' => 'Aduan awam dan tindakan susulan',
            'ikon' => 'bi-clipboard2-pulse-fill',
            'jenis' => 'asas',
            'tambahan' => [
                'aduan.terima' => 'Terima & Tolak aduan',
                'aduan.penyelenggaraan' => 'Kemaskini penyelenggaraan',
            ],
        ],
        'laporan' => [
            'label' => 'Laporan',
            'penerangan' => 'Pilih laporan yang boleh dijana',
            'ikon' => 'bi-bar-chart-line-fill',
            'jenis' => 'senarai',
            'tambahan' => [
                'laporan.bangunan' => 'Laporan Aset Bangunan',
                'laporan.perjanjian_penyewa' => 'Laporan Tempoh Perjanjian Penyewa',
                'laporan.tanah' => 'Laporan Aset Tanah',
                'laporan.aduan' => 'Laporan Aduan',
                'laporan.penyelenggaraan' => 'Laporan Penyelenggaraan',
                'laporan.pemeriksaan' => 'Laporan Rekod Pemeriksaan Premis',
            ],
        ],
    ];

    /** Peranan yang boleh diubah di Tetapan (SYSTEM dikunci akses penuh). */
    public const PERANAN = ['PGT', 'BPH', 'BP', 'KJ'];

    private static array $cachePeranan = [];

    private static array $cachePengguna = [];

    /**
     * Semua kunci kebenaran yang sah.
     */
    public static function semuaKebenaran(): array
    {
        $kunci = [];

        foreach (self::MODUL as $kod => $modul) {
            if ($modul['jenis'] !== 'senarai') {
                $kunci[] = "{$kod}.lihat";
            }

            if ($modul['jenis'] === 'tahap') {
                $kunci[] = "{$kod}.ubah";
            }

            array_push($kunci, ...array_keys($modul['tambahan']));
        }

        return $kunci;
    }

    public static function wujud(string $kebenaran): bool
    {
        return in_array($kebenaran, self::semuaKebenaran(), true);
    }

    /**
     * Kebenaran lalai bagi satu peranan.
     */
    public static function bagiPeranan(string $peranan): array
    {
        if ($peranan === 'SYSTEM') {
            return self::semuaKebenaran();
        }

        return self::$cachePeranan[$peranan] ??= AksesPeranan::query()
            ->where('akp_peranan', $peranan)
            ->pluck('akp_kebenaran')
            ->all();
    }

    /**
     * Pengecualian pengguna: [kebenaran => true (benarkan) | false (tolak)].
     */
    public static function pengecualian(User $user): array
    {
        return AksesPengguna::query()
            ->where('usr_id', $user->usr_id)
            ->pluck('aku_dibenarkan', 'aku_kebenaran')
            ->map(fn ($nilai) => (bool) $nilai)
            ->all();
    }

    /**
     * Kebenaran berkesan bagi pengguna (peranan + pengecualian).
     */
    public static function untuk(User $user): array
    {
        if ($user->usr_level === 'SYSTEM') {
            return self::semuaKebenaran();
        }

        if (isset(self::$cachePengguna[$user->usr_id])) {
            return self::$cachePengguna[$user->usr_id];
        }

        $set = array_fill_keys(self::bagiPeranan((string) $user->usr_level), true);

        foreach (self::pengecualian($user) as $kebenaran => $dibenarkan) {
            if ($dibenarkan) {
                $set[$kebenaran] = true;
            } else {
                unset($set[$kebenaran]);
            }
        }

        // Ubah sentiasa termasuk Lihat; kebenaran tambahan modul memerlukan Lihat
        foreach (self::MODUL as $kod => $modul) {
            if (isset($set["{$kod}.ubah"])) {
                $set["{$kod}.lihat"] = true;
            }

            if ($modul['jenis'] !== 'senarai' && ! isset($set["{$kod}.lihat"])) {
                foreach (array_keys($modul['tambahan']) as $tambahan) {
                    unset($set[$tambahan]);
                }
            }
        }

        return self::$cachePengguna[$user->usr_id] = array_keys($set);
    }

    /**
     * Semak kebenaran. "laporan.*" = mana-mana kebenaran dalam modul itu.
     */
    public static function boleh(?User $user, string $kebenaran): bool
    {
        if (! $user || $user->usr_status !== 'ACTIVE') {
            return false;
        }

        if ($user->usr_level === 'SYSTEM') {
            return true;
        }

        $senarai = self::untuk($user);

        if (str_ends_with($kebenaran, '.*')) {
            $awalan = substr($kebenaran, 0, -1);

            foreach ($senarai as $item) {
                if (str_starts_with($item, $awalan)) {
                    return true;
                }
            }

            return false;
        }

        return in_array($kebenaran, $senarai, true);
    }

    /**
     * Tahap modul (TIADA / LIHAT / UBAH) daripada satu set kebenaran.
     */
    public static function tahapDaripada(array $set, string $modul): string
    {
        if (in_array("{$modul}.ubah", $set, true)) {
            return self::UBAH;
        }

        return in_array("{$modul}.lihat", $set, true) ? self::LIHAT : self::TIADA;
    }

    public static function lupakanCache(): void
    {
        self::$cachePeranan = [];
        self::$cachePengguna = [];
    }
}
