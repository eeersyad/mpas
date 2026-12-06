<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Akses Pengguna: kebenaran lalai ikut peranan + pengecualian ikut pengguna.
 * Menggantikan senarai peranan yang dikodkan tetap dan Akses Penyelenggaraan.
 */
return new class extends Migration
{
    // Kebenaran lalai = akses semasa sebelum perubahan ini
    private const LALAI = [
        'BPH' => [
            'bangunan.lihat', 'bangunan.ubah',
            'tanah.lihat', 'tanah.ubah',
            'kodqr.lihat', 'kodqr.ubah',
            'aduan.lihat', 'aduan.terima',
            'laporan.bangunan', 'laporan.perjanjian_penyewa', 'laporan.tanah',
            'laporan.aduan', 'laporan.penyelenggaraan', 'laporan.pemeriksaan',
        ],
        'BP' => [
            'tanah.lihat', 'tanah.ubah',
            'laporan.tanah',
        ],
        'KJ' => [
            'aduan.lihat', 'aduan.penyelenggaraan',
            'laporan.aduan', 'laporan.penyelenggaraan',
        ],
    ];

    public function up(): void
    {
        Schema::create('akses_peranan', function (Blueprint $table) {
            $table->id('akp_id');
            $table->string('akp_peranan', 20);
            $table->string('akp_kebenaran', 60);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['akp_peranan', 'akp_kebenaran']);
        });

        Schema::create('akses_pengguna', function (Blueprint $table) {
            $table->id('aku_id');
            $table->unsignedBigInteger('usr_id');
            $table->string('aku_kebenaran', 60);
            $table->boolean('aku_dibenarkan');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['usr_id', 'aku_kebenaran']);
            $table->index('usr_id');
        });

        $sekarang = now();

        foreach (self::LALAI as $peranan => $senarai) {
            foreach ($senarai as $kebenaran) {
                DB::table('akses_peranan')->insert([
                    'akp_peranan' => $peranan,
                    'akp_kebenaran' => $kebenaran,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }
        }

        $this->pindahAksesPenyelenggaraan($sekarang);
    }

    /**
     * Akses penyelenggaraan per pengguna sebelum ini dikekalkan sebagai pengecualian.
     */
    private function pindahAksesPenyelenggaraan($sekarang): void
    {
        if (! Schema::hasTable('tetapan_akses_penyelenggaraan')) {
            return;
        }

        $senarai = DB::table('tetapan_akses_penyelenggaraan as a')
            ->join('users as u', 'u.usr_id', '=', 'a.usr_id')
            ->where('a.tap_status', 'ACTIVE')
            ->where('u.usr_level', '!=', 'SYSTEM')
            ->get(['a.usr_id', 'a.tap_tahap', 'u.usr_level']);

        foreach ($senarai as $akses) {
            $lalai = self::LALAI[$akses->usr_level] ?? [];
            $kebenaran = ['bangunan.lihat', 'laporan.pemeriksaan'];

            if ($akses->tap_tahap === 'ISI') {
                $kebenaran[] = 'bangunan.pemeriksaan';
            }

            foreach ($kebenaran as $kunci) {
                if (in_array($kunci, $lalai, true)) {
                    continue;
                }

                DB::table('akses_pengguna')->insert([
                    'usr_id' => $akses->usr_id,
                    'aku_kebenaran' => $kunci,
                    'aku_dibenarkan' => true,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('akses_pengguna');
        Schema::dropIfExists('akses_peranan');
    }
};
