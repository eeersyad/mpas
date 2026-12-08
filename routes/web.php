<?php

use App\Http\Controllers\PortalAwamController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengurusanPenggunaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TetapanController;
use App\Http\Controllers\TetapanKomponenController;
use App\Http\Controllers\TetapanPegawaiController;
use App\Http\Controllers\TetapanAksesController;
use App\Http\Controllers\TetapanStatusAsetController;
use App\Http\Controllers\PengurusanTanahController;
use App\Http\Controllers\PengurusanBangunanController;
use App\Http\Controllers\PengurusanAduanController;
use App\Http\Controllers\PengurusanKodQrController;
use App\Http\Controllers\AduanAwamController;
use App\Http\Controllers\StatusAduanController;
use App\Http\Controllers\PengurusanLaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\GambarPemeriksaanController;
use Illuminate\Support\Facades\Route;

// Laman utama: orang awam nampak pilihan perkhidmatan; kakitangan yang sudah log masuk terus ke Dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('laman-utama', [
        'hubungan' => config('portal.hubungan'),
    ]);
})->middleware(['throttle:60,1', 'bahasa'])->name('utama');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])
        ->middleware('throttle:login')
        ->name('authenticate');

    
});

// Aduan awam melalui kod QR (tanpa log masuk)
// Tukar bahasa halaman awam aduan (BM / EN)
Route::get('/bahasa/{kod}', function (string $kod) {
    session(['bahasa' => $kod]);

    return back();
})->whereIn('kod', \App\Http\Middleware\TetapkanBahasa::BAHASA)->middleware('throttle:30,1')->name('bahasa');

Route::get('/laporan/{kod}', [AduanAwamController::class, 'create'])
    ->middleware(['throttle:20,1', 'bahasa'])
    ->name('aduan.awam.create');

Route::post('/laporan/{kod}', [AduanAwamController::class, 'store'])
    ->middleware(['throttle:5,10,aduan-awam', 'bahasa'])
    ->name('aduan.awam.store');

// Portal Awam: aset untuk disewa, peta & navigasi (tanpa log masuk)
Route::middleware('throttle:60,1')->prefix('awam')->name('portal.')->group(function () {
    Route::get('/', [PortalAwamController::class, 'sewa'])->name('sewa');
    Route::redirect('/sewa', '/awam')->name('index');
    Route::get('/bangunan/{bangunan}', [PortalAwamController::class, 'bangunan'])->name('sewa.bangunan');
    Route::redirect('/tanah/{tanah}', '/awam');
    Route::get('/manifest.webmanifest', [PortalAwamController::class, 'manifest'])->name('manifest');
    Route::get('/sw.js', [PortalAwamController::class, 'serviceWorker'])->name('sw');
    Route::get('/gambar/{jenis}/{dokumen}/{saiz?}', [PortalAwamController::class, 'gambar'])
        ->whereIn('jenis', ['bangunan'])
        ->whereNumber('dokumen')
        ->whereIn('saiz', ['kecil', 'besar'])
        ->name('gambar');
});

// Semak status aduan (awam, tanpa log masuk)
Route::middleware(['throttle:60,1', 'bahasa'])->group(function () {
    Route::get('/status-aduan', [StatusAduanController::class, 'borang'])
        ->name('aduan.status');

    Route::post('/status-aduan', [StatusAduanController::class, 'cari'])
        ->name('aduan.status.cari');

    Route::get('/status-aduan/{rujukan}', [StatusAduanController::class, 'papar'])
        ->middleware('signed')
        ->name('aduan.status.papar');
});

// KUMPULAN SYSTEM
Route::middleware('peranan:SYSTEM')->group(function () {
    Route::get('/pengguna', [PengurusanPenggunaController::class, 'index'])
        ->name('pengguna.index');

    Route::get('/pengguna/daftar', [PengurusanPenggunaController::class, 'create'])
        ->name('pengguna.create');

    Route::post('/pengguna', [PengurusanPenggunaController::class, 'store'])
        ->name('pengguna.store');

    Route::get('/pengguna/{pengguna}/kemaskini', [PengurusanPenggunaController::class, 'edit'])
        ->name('pengguna.edit');

    Route::put('/pengguna/{pengguna}', [PengurusanPenggunaController::class, 'update'])
        ->name('pengguna.update');

    Route::delete('/pengguna/{pengguna}', [PengurusanPenggunaController::class, 'destroy'])
        ->name('pengguna.destroy');
});

// KOD QR (Tetapan > Akses Pengguna)
Route::middleware('akses:kodqr.lihat')->group(function () {
    Route::get('/kod-qr', [PengurusanKodQrController::class, 'index'])
        ->name('kodqr.index');

    Route::get('/kod-qr/{bangunan}', [PengurusanKodQrController::class, 'show'])
        ->name('kodqr.show');
});

Route::put('/kod-qr/{bangunan}/status', [PengurusanKodQrController::class, 'kemaskiniStatus'])
    ->middleware('akses:kodqr.ubah')
    ->name('kodqr.status');

//KUMPULAN AUTH
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/laporan-sistem', [PengurusanLaporanController::class, 'index'])
        ->middleware('akses:laporan.*')
        ->name('laporan.index');

    Route::get(
        '/laporan-sistem/{jenis}/excel',
        [PengurusanLaporanController::class, 'excel']
    )
        ->middleware('akses:laporan.*')
        ->name('laporan.excel');

    Route::get(
        '/laporan-sistem/{jenis}/pdf',
        [PengurusanLaporanController::class, 'pdf']
    )
        ->middleware('akses:laporan.*')
        ->name('laporan.pdf');

    Route::get(
        '/laporan-sistem/{jenis}',
        [PengurusanLaporanController::class, 'papar']
    )
        ->middleware('akses:laporan.*')
        ->name('laporan.papar');

    Route::get('/profil', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::middleware('peranan:SYSTEM')->group(function () {
        Route::get('/tetapan', [TetapanController::class, 'index'])
            ->name('tetapan.index');

        Route::get('/tetapan/rujukan', [TetapanController::class, 'rujukan'])
            ->name('tetapan.rujukan');

        Route::put('/tetapan/rujukan', [TetapanController::class, 'kemaskiniRujukan'])
            ->name('tetapan.rujukan.kemaskini');

        Route::get('/tetapan/aduan', [TetapanController::class, 'aduan'])
            ->name('tetapan.aduan');

        Route::put('/tetapan/aduan', [TetapanController::class, 'kemaskiniAduan'])
            ->name('tetapan.aduan.kemaskini');

        Route::get('/tetapan/penyewa', [TetapanController::class, 'penyewa'])
            ->name('tetapan.penyewa');

        Route::put('/tetapan/penyewa', [TetapanController::class, 'kemaskiniPenyewa'])
            ->name('tetapan.penyewa.kemaskini');
        
        Route::get('/tetapan/komponen', [TetapanKomponenController::class, 'index'])
            ->name('tetapan.komponen');

        Route::post('/tetapan/komponen', [TetapanKomponenController::class, 'simpan'])
            ->name('tetapan.komponen.simpan');

        Route::put('/tetapan/komponen/{komponen}', [TetapanKomponenController::class, 'kemaskini'])
            ->name('tetapan.komponen.kemaskini');

        Route::patch('/tetapan/komponen/{komponen}/status', [TetapanKomponenController::class, 'togolStatus'])
            ->name('tetapan.komponen.status');

        Route::get('/tetapan/akses', [TetapanAksesController::class, 'index'])
            ->name('tetapan.akses');

        Route::put('/tetapan/akses/peranan', [TetapanAksesController::class, 'kemaskiniPeranan'])
            ->name('tetapan.akses.peranan');

        Route::get('/tetapan/akses/pengguna/{pengguna}', [TetapanAksesController::class, 'pengguna'])
            ->name('tetapan.akses.pengguna.edit');

        Route::put('/tetapan/akses/pengguna/{pengguna}', [TetapanAksesController::class, 'kemaskiniPengguna'])
            ->name('tetapan.akses.pengguna');

        // Alamat lama Akses Penyelenggaraan
        Route::redirect('/tetapan/penyelenggaraan', '/tetapan/akses')
            ->name('tetapan.penyelenggaraan');

        Route::get('/tetapan/status-aset', [TetapanStatusAsetController::class, 'index'])
            ->name('tetapan.status-aset');

        Route::post('/tetapan/status-aset', [TetapanStatusAsetController::class, 'simpan'])
            ->name('tetapan.status-aset.simpan');

        Route::put('/tetapan/status-aset/{status}', [TetapanStatusAsetController::class, 'kemaskini'])
            ->name('tetapan.status-aset.kemaskini');

        Route::patch('/tetapan/status-aset/{status}/status', [TetapanStatusAsetController::class, 'togolStatus'])
            ->name('tetapan.status-aset.status');

        Route::get('/tetapan/pegawai', [TetapanPegawaiController::class, 'index'])
            ->name('tetapan.pegawai');

        Route::post('/tetapan/pegawai', [TetapanPegawaiController::class, 'simpan'])
            ->name('tetapan.pegawai.simpan');

        Route::put('/tetapan/pegawai/{pegawai}', [TetapanPegawaiController::class, 'kemaskini'])
            ->name('tetapan.pegawai.kemaskini');

        Route::patch('/tetapan/pegawai/{pegawai}/status', [TetapanPegawaiController::class, 'togolStatus'])
            ->name('tetapan.pegawai.status');
    });

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    Route::post('/sesi/kekal', [LoginController::class, 'kekalSesi'])->name('sesi.kekal');

    // ASET TANAH (Tetapan > Akses Pengguna)
    Route::middleware('akses:tanah.lihat')->group(function () {
        Route::get('/aset-tanah', [PengurusanTanahController::class, 'index'])
            ->name('tanah.index');

        Route::get('/aset-tanah/{tanah}/pdf', [PengurusanTanahController::class, 'muatTurunPdf'])
            ->name('tanah.pdf');

        Route::get('/aset-tanah/{tanah}/zip', [PengurusanTanahController::class, 'muatTurunZip'])
            ->name('tanah.zip');

        Route::get('/aset-tanah/{tanah}/butiran', [PengurusanTanahController::class, 'butiran'])
            ->name('tanah.butiran');

        Route::get('/aset-tanah/{tanah}/dokumen/{dokumen}', [PengurusanTanahController::class, 'lihatDokumen'])
            ->name('tanah.dokumen.lihat');
    });

    Route::middleware('akses:tanah.ubah')->group(function () {
        Route::get('/aset-tanah/daftar', [PengurusanTanahController::class, 'create'])
            ->name('tanah.create');

        Route::post('/aset-tanah', [PengurusanTanahController::class, 'store'])
            ->name('tanah.store');

        Route::get('/aset-tanah/{tanah}/kemaskini', [PengurusanTanahController::class, 'edit'])
            ->name('tanah.edit');

        Route::put('/aset-tanah/{tanah}', [PengurusanTanahController::class, 'update'])
            ->name('tanah.update');

        Route::delete('/aset-tanah/{tanah}/dokumen/{dokumen}', [PengurusanTanahController::class, 'hapusDokumen'])
            ->name('tanah.dokumen.hapus');
    });

    // ASET BANGUNAN (Tetapan > Akses Pengguna)
    // Nota: '/aset-bangunan/daftar' mesti didaftarkan sebelum '/aset-bangunan/{bangunan}/...'
    Route::get('/aset-bangunan/daftar', [PengurusanBangunanController::class, 'create'])
        ->middleware('akses:bangunan.ubah')
        ->name('bangunan.create');

    Route::middleware('akses:bangunan.lihat')->group(function () {
        Route::get('/aset-bangunan', [PengurusanBangunanController::class, 'index'])
            ->name('bangunan.index');

        Route::get('/aset-bangunan/{bangunan}/butiran', [PengurusanBangunanController::class, 'butiran'])
            ->name('bangunan.butiran');

        Route::get('/aset-bangunan/{bangunan}/pdf', [PengurusanBangunanController::class, 'muatTurunPdf'])
            ->name('bangunan.pdf');

        Route::get('/aset-bangunan/{bangunan}/zip', [PengurusanBangunanController::class, 'muatTurunZip'])
            ->name('bangunan.zip');

        Route::get('/aset-bangunan/{bangunan}/pdf-pemeriksaan', [PengurusanBangunanController::class, 'muatTurunPdfPemeriksaan'])
            ->name('bangunan.pdf-pemeriksaan');

        Route::get(
            '/aset-bangunan/{bangunan}/dokumen/{dokumen}',
            [PengurusanBangunanController::class, 'lihatDokumen']
        )->name('bangunan.dokumen.lihat');
    });

    Route::middleware('akses:bangunan.ubah')->group(function () {
        Route::post('/aset-bangunan', [PengurusanBangunanController::class, 'store'])
            ->name('bangunan.store');

        Route::get('/aset-bangunan/{bangunan}/kemaskini', [PengurusanBangunanController::class, 'edit'])
            ->name('bangunan.edit');

        Route::put('/aset-bangunan/{bangunan}', [PengurusanBangunanController::class, 'update'])
            ->name('bangunan.update');

        Route::delete(
            '/aset-bangunan/{bangunan}/dokumen/{dokumen}',
            [PengurusanBangunanController::class, 'hapusDokumen']
        )->name('bangunan.dokumen.hapus');
    });

    // Gambar pemeriksaan penyelenggaraan: akses disemak dalam controller
    Route::post('/pemeriksaan/gambar-sementara', [GambarPemeriksaanController::class, 'simpanSementara'])
        ->middleware('throttle:120,1')
        ->name('pemeriksaan.gambar.simpan-sementara');

    Route::get('/pemeriksaan/gambar-sementara/{token}', [GambarPemeriksaanController::class, 'lihatSementara'])
        ->where('token', '[0-9a-f\\-]{36}\\.(jpg|jpeg|png|webp)')
        ->name('pemeriksaan.gambar.sementara');

    Route::get('/pemeriksaan/{pemeriksaan}/gambar/{gambar}', [GambarPemeriksaanController::class, 'lihat'])
        ->whereNumber('gambar')
        ->name('pemeriksaan.gambar.lihat');

    Route::get('/pemeriksaan/{pemeriksaan}/gambar/{gambar}/muat-turun', [GambarPemeriksaanController::class, 'muatTurun'])
        ->whereNumber('gambar')
        ->name('pemeriksaan.gambar.muat-turun');
        
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
        ->name('notifikasi.index');

    Route::put('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
        ->name('notifikasi.baca-semua');

    Route::put('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])
        ->name('notifikasi.baca');

    // ADUAN (Tetapan > Akses Pengguna)
    Route::middleware('akses:aduan.lihat')->group(function () {
        Route::get('/aduan', [PengurusanAduanController::class, 'index'])
            ->name('aduan.index');

        Route::get('/aduan/{aduan}', [PengurusanAduanController::class, 'show'])
            ->name('aduan.show');
    });

    Route::middleware('akses:aduan.terima')->group(function () {
        Route::put('/aduan/{aduan}/terima', [PengurusanAduanController::class, 'terima'])
            ->name('aduan.terima');

        Route::put('/aduan/{aduan}/tolak', [PengurusanAduanController::class, 'tolak'])
            ->name('aduan.tolak');
    });

    Route::put(
        '/aduan/{aduan}/penyelenggaraan',
        [PengurusanAduanController::class, 'kemaskiniPenyelenggaraan']
    )
        ->middleware('akses:aduan.penyelenggaraan')
        ->name('aduan.penyelenggaraan');

    
});
