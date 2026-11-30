@extends('layouts.utama')

@section('tajuk', 'Butiran Aduan')

@section('kandungan')
    @php
        $user = auth()->user();

        $bolehProses = $user->mempunyaiPeranan(['SYSTEM', 'BPH'])
            && $aduan->cmp_status === 'BARU';

        $bolehSenggara = $user->mempunyaiPeranan(['SYSTEM', 'KJ'])
            && $aduan->cmp_accepted_by !== null
            && $aduan->cmp_status !== 'SELESAI';

        $statusKelas = match ($aduan->cmp_status) {
            'BARU' => 'baru',
            'DITERIMA' => 'diterima',
            'DALAM_PENYELENGGARAAN' => 'penyelenggaraan',
            'SELESAI' => 'selesai',
            default => 'baru',
        };

        $statusIkon = match ($aduan->cmp_status) {
            'BARU' => 'bi-hourglass-split',
            'DITERIMA' => 'bi-clipboard2-check-fill',
            'DALAM_PENYELENGGARAAN' => 'bi-tools',
            'SELESAI' => 'bi-check-circle-fill',
            default => 'bi-info-circle-fill',
        };

        $ditolak = $aduan->cmp_status === 'SELESAI'
            && $aduan->cmp_accepted_by === null;
    @endphp

    @php
        // Paparan telefon: pautan navigasi & keadaan penunjuk kemajuan
        $bangunanAduan = $aduan->bangunan;
        $pautanNavigasi = ($bangunanAduan?->asb_latitude && $bangunanAduan?->asb_longitude)
            ? 'https://www.google.com/maps/dir/?api=1&destination=' . $bangunanAduan->asb_latitude . ',' . $bangunanAduan->asb_longitude
            : ($bangunanAduan?->asb_gmaps_location ?: null);

        $namaPengadu = $aduan->penyewa?->tnt_name ?? $aduan->cmp_reporter_name ?? 'Orang Awam';
        $telefonPengadu = ! $aduan->tnt_id ? $aduan->cmp_reporter_phone : null;

        $langkahMini = [
            ['label' => 'Diterima', 'keadaan' => 'selesai'],
            [
                'label' => $ditolak ? 'Ditolak' : 'Semakan',
                'keadaan' => $ditolak ? 'ditolak' : ($aduan->cmp_accepted_at ? 'selesai' : 'aktif'),
            ],
        ];

        if (! $ditolak) {
            $langkahMini[] = [
                'label' => 'Senggara',
                'keadaan' => $aduan->cmp_maintenance_date || $aduan->cmp_status === 'SELESAI'
                    ? 'selesai'
                    : (in_array($aduan->cmp_status, ['DITERIMA', 'DALAM_PENYELENGGARAAN'], true) ? 'aktif' : ''),
            ];
        }

        $langkahMini[] = ['label' => 'Selesai', 'keadaan' => $aduan->cmp_status === 'SELESAI' ? 'selesai' : ''];
    @endphp

    {{-- ===================== TELEFON: bar aplikasi ===================== --}}
    <div class="bar-apl-halaman d-md-none">
        <a href="{{ route('aduan.index') }}" class="butang-bar-apl" aria-label="Kembali ke senarai aduan">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </a>

        <span class="tajuk-bar-apl">Aduan</span>

        <div class="dropdown">
            <button type="button" class="butang-bar-apl" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Pilihan lain">
                <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end menu-kad">
                @if ($aduan->cmp_ref_no)
                    <li><button type="button" class="dropdown-item" data-salin-teks="{{ $aduan->cmp_ref_no }}"><i class="bi bi-copy" aria-hidden="true"></i>Salin no. rujukan</button></li>
                @endif

                @if ($pautanNavigasi)
                    <li><a class="dropdown-item" href="{{ $pautanNavigasi }}" target="_blank" rel="noopener"><i class="bi bi-compass" aria-hidden="true"></i>Navigasi ke lokasi</a></li>
                @endif
            </ul>
        </div>
    </div>

    {{-- ===================== TELEFON: ringkasan ===================== --}}
    <div class="hero-aduan-apl d-md-none">
        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
            <span class="lencana-status-aduan {{ $statusKelas }}">
                <i class="bi {{ $statusIkon }}"></i>
                {{ $ditolak ? 'Ditolak' : \App\Support\Paparan::label($aduan->cmp_status) }}
            </span>

            @if ($aduan->cmp_ref_no)
                <span class="rujukan-aduan-apl">{{ $aduan->cmp_ref_no }}</span>
            @endif
        </div>

        <h2>{{ \App\Support\Paparan::label($aduan->cmp_damage_type) }}</h2>
        <p class="mb-1">{{ $bangunanAduan?->asb_name ?? 'Aset Bangunan' }}</p>
        <p class="teks-masa-apl mb-0">
            <i class="bi bi-clock me-1"></i>{{ $aduan->cmp_received_date?->format('d/m/Y, h:i A') ?? '-' }}
        </p>

        <ol class="penunjuk-mini-aduan" aria-label="Kemajuan aduan">
            @foreach ($langkahMini as $item)
                <li class="{{ $item['keadaan'] }}">
                    <span class="titik-mini" aria-hidden="true"></span>
                    <small>{{ $item['label'] }}</small>
                </li>
            @endforeach
        </ol>
    </div>

    {{-- ===================== TELEFON: pengadu & butiran ===================== --}}
    <div class="d-md-none mb-3">
        <p class="label-kumpulan-apl">Pengadu</p>
        <div class="kad-senarai-apl mb-3">
            <div class="baris-senarai-apl">
                <span>Nama</span>
                <strong>{{ $namaPengadu }}</strong>
            </div>

            <div class="baris-senarai-apl">
                <span>Jenis</span>
                <strong>{{ $aduan->tnt_id ? 'Penyewa' : 'Orang Awam' }}</strong>
            </div>

            @if ($telefonPengadu)
                <div class="baris-senarai-apl">
                    <span>Telefon</span>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $telefonPengadu) }}" class="butang-hubungi-apl">
                        <i class="bi bi-telephone-fill me-1"></i>{{ $telefonPengadu }}
                    </a>
                </div>
            @endif

            @if ($aduan->cmp_reporter_email)
                <div class="baris-senarai-apl">
                    <span>Emel</span>
                    <a href="mailto:{{ $aduan->cmp_reporter_email }}" class="text-break">{{ $aduan->cmp_reporter_email }}</a>
                </div>
            @endif
        </div>

        <p class="label-kumpulan-apl">Keterangan</p>
        <div class="kad-senarai-apl mb-3">
            <p class="catatan-apl mb-0">{{ $aduan->cmp_note ?: 'Tiada keterangan tambahan diberikan.' }}</p>
        </div>

        @if ($pautanNavigasi)
            <a href="{{ $pautanNavigasi }}" target="_blank" rel="noopener" class="btn btn-outline-secondary w-100 butang-navigasi-apl">
                <i class="bi bi-compass me-1"></i>Navigasi ke lokasi bangunan
            </a>
        @endif
    </div>


    <div class="d-none d-md-flex align-items-center gap-3 mb-4">
        <a href="{{ route('aduan.index') }}" class="butang-kembali-laporan" aria-label="Kembali ke senarai aduan" title="Kembali ke Senarai"><i class="bi bi-arrow-left" aria-hidden="true"></i></a>

        <div>
            <p class="teks-kecil mb-1">PENGURUSAN ADUAN</p>
            <h1 class="tajuk-halaman mb-2">
                Butiran Aduan

                @if ($aduan->cmp_ref_no)
                    <span class="cip-rujukan-aduan">
                        <span>{{ $aduan->cmp_ref_no }}</span>
                        <button type="button" class="butang-salin-rujukan" data-salin-teks="{{ $aduan->cmp_ref_no }}" aria-label="Salin no. rujukan aduan" title="Salin no. rujukan"><i class="bi bi-copy" aria-hidden="true"></i></button>
                    </span>
                @endif
            </h1>
            <p class="teks-penerangan mb-0">
                Semak maklumat aduan dan rekodkan tindakan yang berkaitan.
            </p>
        </div>
    </div>

    <div class="hero-aduan mb-4 d-none d-md-flex">
        <div class="hero-aduan-ikon {{ $statusKelas }}">
            <i class="bi bi-buildings-fill"></i>
        </div>

        <div class="min-w-0 flex-grow-1">
            <span class="teks-kecil d-block mb-1">ASET BANGUNAN TERLIBAT</span>
            <h2 class="h5 fw-bold mb-1">
                {{ $aduan->bangunan?->asb_name ?? 'Aset Bangunan' }}
            </h2>

            <p class="mb-0 text-secondary small">
                <i class="bi bi-hash me-1"></i>
                {{ $aduan->bangunan?->asb_ref_no ?? '-' }}

                <span class="mx-1">·</span>

                <i class="bi bi-calendar-event me-1"></i>
                {{ $aduan->cmp_received_date?->format('d/m/Y, h:i A') ?? '-' }}

                <span class="lencana-status-aduan lencana-status-hero {{ $statusKelas }} ms-2 align-middle">
                    <i class="bi {{ $statusIkon }}"></i>
                    {{ \App\Support\Paparan::label($aduan->cmp_status) }}
                </span>
            </p>
        </div>

        <div class="hero-aduan-pengadu">
            <span class="teks-kecil d-block mb-1">PENGADU</span>
            <strong>
                {{ $aduan->penyewa?->tnt_name
                    ?? $aduan->cmp_reporter_name
                    ?? 'Orang Awam' }}
            </strong>
            <small class="d-block text-secondary">
                {{ $aduan->tnt_id ? 'Penyewa aset' : 'Aduan awam' }}
            </small>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="kad-butiran-aduan mb-4 d-none d-md-block">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="ikon-seksyen-aduan">
                        <i class="bi bi-clipboard2-data"></i>
                    </div>

                    <div>
                        <h2 class="h6 fw-bold mb-0">Maklumat Aduan</h2>
                        <small class="text-secondary">Butiran yang dihantar oleh pengadu.</small>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="item-butiran-aduan">
                            <span>Jenis Kerosakan</span>
                            <strong>
                                {{ \App\Support\Paparan::label($aduan->cmp_damage_type) }}
                            </strong>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="item-butiran-aduan">
                            <span>Jenis Pengadu</span>
                            <strong>{{ $aduan->tnt_id ? 'Penyewa' : 'Orang Awam' }}</strong>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="item-butiran-aduan">
                            <span>Nombor Telefon</span>

                            <strong>
                                @if (! $aduan->tnt_id && $aduan->cmp_reporter_phone)
                                    <i class="bi bi-telephone-fill me-1 text-success"></i>
                                    {{ $aduan->cmp_reporter_phone }}
                                @else
                                    -
                                @endif
                            </strong>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="catatan-aduan">
                            <span>
                                <i class="bi bi-chat-left-text me-1"></i>
                                Keterangan Aduan
                            </span>

                            <p class="mb-0">
                                {{ $aduan->cmp_note ?: 'Tiada keterangan tambahan diberikan.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($aduan->gambar->isNotEmpty())
                <div class="kad-butiran-aduan">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="ikon-seksyen-aduan">
                            <i class="bi bi-images"></i>
                        </div>

                        <div>
                            <h2 class="h6 fw-bold mb-0">Gambar Kerosakan</h2>
                            <small class="text-secondary">
                                {{ $aduan->gambar->count() }} gambar dilampirkan oleh pengadu.
                            </small>
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach ($aduan->gambar as $gambar)
                            <div class="col-3">
                                <button
                                    type="button"
                                    class="gambar-aduan-bingkai"
                                    data-buka-lightbox-aduan
                                    data-sumber="{{ asset('storage/' . $gambar->cmpimg_path) }}"
                                    data-kedudukan="{{ \App\Support\Paparan::label($gambar->cmpimg_position) }}"
                                    data-indeks="{{ $loop->index }}"
                                    aria-label="Lihat gambar kerosakan {{ $loop->iteration }}"
                                >
                                    <img
                                        src="{{ asset('storage/' . $gambar->cmpimg_path) }}"
                                        alt="Gambar kerosakan {{ $loop->iteration }}"
                                    >

                                    <span>
                                        <i class="bi bi-zoom-in"></i>
                                    </span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            @if ($aduan->gambarSiap->isNotEmpty())
                <div class="kad-butiran-aduan mt-4">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="ikon-seksyen-aduan">
                            <i class="bi bi-check2-circle"></i>
                        </div>

                        <div>
                            <h2 class="h6 fw-bold mb-0">
                                Gambar Selepas Penyelenggaraan
                            </h2>

                            <small class="text-secondary">
                                {{ $aduan->gambarSiap->count() }} gambar dimuat naik oleh KJ.
                            </small>
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach ($aduan->gambarSiap as $gambarSiap)
                            <div class="col-3">
                                <button
                                    type="button"
                                    class="gambar-aduan-bingkai"
                                    data-buka-lightbox-aduan
                                    data-sumber="{{ asset('storage/' . $gambarSiap->cmpcimg_path) }}"
                                    aria-label="Lihat gambar selepas penyelenggaraan {{ $loop->iteration }}"
                                >
                                    <img
                                        src="{{ asset('storage/' . $gambarSiap->cmpcimg_path) }}"
                                        alt="Gambar selepas penyelenggaraan {{ $loop->iteration }}"
                                    >

                                    <span>
                                        <i class="bi bi-zoom-in"></i>
                                    </span>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-12 col-lg-5">
            <div class="kad-tindakan-aduan">
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="ikon-tindakan-aduan {{ $statusKelas }}">
                        <i class="bi bi-signpost-split-fill"></i>
                    </div>

                    <div>
                        <h2 class="h6 fw-bold mb-0">Status dan Tindakan</h2>
                        <small class="text-secondary">
                            Rekod perjalanan aduan semasa.
                        </small>
                    </div>
                </div>

                <div class="garis-masa-aduan mb-4">
                    <div class="langkah-aduan selesai">
                        <div class="bulatan-langkah-aduan">
                            <i class="bi bi-send-check-fill"></i>
                        </div>

                        <div>
                            <strong>Aduan Diterima</strong>
                            <span>
                                {{ $aduan->cmp_received_date?->format('d/m/Y, h:i A') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="langkah-aduan {{ $aduan->cmp_accepted_at ? 'selesai' : ($ditolak ? 'selesai' : '') }}">
                        <div class="bulatan-langkah-aduan">
                            <i class="bi {{ $ditolak ? 'bi-x-circle-fill' : 'bi-clipboard2-check-fill' }}"></i>
                        </div>

                        <div>
                            <strong>{{ $ditolak ? 'Aduan Ditolak' : 'Semakan BPH' }}</strong>
                            <span>
                                @if ($ditolak)
                                    Aduan tidak diteruskan untuk penyelenggaraan.
                                @elseif ($aduan->cmp_accepted_at)
                                    {{ $aduan->cmp_accepted_at->format('d/m/Y, h:i A') }}
                                @else
                                    Menunggu keputusan BPH.
                                @endif
                            </span>
                        </div>
                    </div>

                    @if (! $ditolak)
                        <div class="langkah-aduan {{ $aduan->cmp_maintenance_date ? 'selesai' : '' }}">
                            <div class="bulatan-langkah-aduan">
                                <i class="bi bi-tools"></i>
                            </div>

                            <div>
                                <strong>Penyelenggaraan</strong>
                                <span>
                                    {{ $aduan->cmp_maintenance_date?->format('d/m/Y') ?? 'Belum direkodkan.' }}
                                </span>
                            </div>
                        </div>
                    @endif

                    <div class="langkah-aduan {{ $aduan->cmp_status === 'SELESAI' ? 'selesai' : '' }}">
                        <div class="bulatan-langkah-aduan">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <div>
                            <strong>Selesai</strong>
                            <span>
                                {{ $aduan->cmp_completed_at?->format('d/m/Y, h:i A') ?? 'Belum selesai.' }}
                            </span>
                        </div>
                    </div>
                </div>

                @if ($bolehProses)
                    <div class="panel-tindakan-bph lembaran-tindakan-apl" id="lembaranTindakanAduan">
                        <div class="kepala-lembaran-apl d-md-none">
                            <span class="pemegang-panel" aria-hidden="true"></span>
                            <button type="button" class="btn-close" data-tutup-lembaran aria-label="Tutup"></button>
                        </div>

                        <h3 class="h6 fw-bold mb-1">Keputusan BPH</h3>
                        <p class="text-secondary small mb-3">
                            Terima aduan untuk dihantar kepada KJ atau tolak jika berpunca daripada pihak pengadu.
                        </p>

                        <form
                            method="POST"
                            action="{{ route('aduan.terima', $aduan) }}"
                            class="mb-3"
                            data-terima-aduan
                        >
                            @csrf
                            @method('PUT')

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle me-2"></i>Terima Aduan
                            </button>
                        </form>

                        <form
                            method="POST"
                            action="{{ route('aduan.tolak', $aduan) }}"
                            data-tolak-aduan
                        >
                            @csrf
                            @method('PUT')

                            <label for="cmp_completion_note" class="label-penapis">
                                <i class="bi bi-chat-square-text"></i>
                                Sebab Penolakan <span class="text-danger">*</span>
                            </label>

                            <textarea
                                id="cmp_completion_note"
                                name="cmp_completion_note"
                                rows="4"
                                class="form-control kawalan-penapis mb-3 @error('cmp_completion_note') is-invalid @enderror"
                                placeholder="Contoh: Kerosakan berpunca daripada kecuaian penyewa."
                                required
                            >{{ old('cmp_completion_note') }}</textarea>

                            @error('cmp_completion_note')
                                <div class="invalid-feedback d-block mb-3">{{ $message }}</div>
                            @enderror

                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-x-circle me-2"></i>Tolak Aduan
                            </button>
                        </form>
                    </div>
                @elseif ($bolehSenggara)
                    <div class="panel-tindakan-kj lembaran-tindakan-apl" id="lembaranTindakanAduan">
                        <div class="kepala-lembaran-apl d-md-none">
                            <span class="pemegang-panel" aria-hidden="true"></span>
                            <button type="button" class="btn-close" data-tutup-lembaran aria-label="Tutup"></button>
                        </div>

                        <h3 class="h6 fw-bold mb-1">Kemaskini Penyelenggaraan</h3>
                        <p class="text-secondary small mb-3">
                            Rekodkan tindakan KJ selepas kerja penyelenggaraan dijalankan.
                        </p>

                        <form
                            method="POST"
                            action="{{ route('aduan.penyelenggaraan', $aduan) }}"
                            enctype="multipart/form-data"
                            data-kemaskini-aduan
                        >
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="cmp_status" class="label-penapis">
                                    <i class="bi bi-clipboard-check"></i>
                                    Status Aduan <span class="text-danger">*</span>
                                </label>

                                <select
                                    id="cmp_status"
                                    name="cmp_status"
                                    class="form-select kawalan-penapis @error('cmp_status') is-invalid @enderror"
                                    required
                                >
                                    <option value="">-- Pilih Status --</option>

                                    <option
                                        value="DALAM_PENYELENGGARAAN"
                                        @selected(old('cmp_status', $aduan->cmp_status) === 'DALAM_PENYELENGGARAAN')
                                    >
                                        Dalam Penyelenggaraan
                                    </option>

                                    <option
                                        value="SELESAI"
                                        @selected(old('cmp_status', $aduan->cmp_status) === 'SELESAI')
                                    >
                                        Selesai
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="cmp_maintenance_date" class="label-penapis">
                                    <i class="bi bi-calendar-check"></i>
                                    Tarikh Penyelenggaraan
                                </label>

                                <input
                                    type="date"
                                    id="cmp_maintenance_date"
                                    name="cmp_maintenance_date"
                                    value="{{ old('cmp_maintenance_date', $aduan->cmp_maintenance_date?->format('Y-m-d')) }}"
                                    class="form-control kawalan-penapis @error('cmp_maintenance_date') is-invalid @enderror"
                                >
                            </div>

                            <div class="mb-4">
                                <label for="cmp_completion_note" class="label-penapis">
                                    <i class="bi bi-pencil-square"></i>
                                    Catatan Penyelenggaraan
                                </label>

                                <textarea
                                    id="cmp_completion_note"
                                    name="cmp_completion_note"
                                    rows="5"
                                    class="form-control kawalan-penapis @error('cmp_completion_note') is-invalid @enderror"
                                    placeholder="Nyatakan tindakan penyelenggaraan yang telah dijalankan."
                                >{{ old('cmp_completion_note', $aduan->cmp_completion_note) }}</textarea>
                            </div>

                            <div
                                id="ruangGambarSiap"
                                class="mb-4"
                                data-pilihan-gambar-siap
                                @if (old('cmp_status', $aduan->cmp_status) !== 'SELESAI') hidden @endif
                            >
                                <label class="label-penapis">
                                    <i class="bi bi-camera-fill"></i>
                                    Gambar Selepas Penyelenggaraan
                                </label>

                                <div class="pilihan-gambar-awam">
                                    <button
                                        type="button"
                                        class="butang-pilih-gambar"
                                        data-buka-galeri-siap
                                    >
                                        <i class="bi bi-images"></i>

                                        <span>
                                            <strong>Pilih dari Galeri</strong>
                                            <small>Pilih gambar daripada peranti</small>
                                        </span>
                                    </button>

                                    <button
                                        type="button"
                                        class="butang-pilih-gambar"
                                        data-buka-kamera-siap
                                    >
                                        <i class="bi bi-camera-fill"></i>

                                        <span>
                                            <strong>Ambil Gambar</strong>
                                            <small>Guna kamera telefon</small>
                                        </span>
                                    </button>
                                </div>

                                <input
                                    id="gambarSiapGaleri"
                                    type="file"
                                    name="gambar_siap[]"
                                    accept="image/jpeg,image/png,image/webp"
                                    multiple
                                    class="visually-hidden"
                                    data-gambar-siap-galeri
                                >

                                <div data-input-kamera-siap></div>

                                <div class="form-text" data-status-gambar-siap>
                                    0 daripada 4 gambar dipilih. Saiz setiap gambar tidak melebihi 5 MB.
                                </div>

                                <div
                                    class="preview-gambar-awam"
                                    data-preview-gambar-siap
                                    aria-live="polite"
                                ></div>

                                @error('gambar_siap')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror

                                @error('gambar_siap.*')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi {{ $aduan->cmp_status === 'DITERIMA' ? 'bi-check2-circle' : 'bi-arrow-repeat' }} me-2"></i>
                                {{ $aduan->cmp_status === 'DITERIMA' ? 'Simpan' : 'Kemaskini' }}
                            </button>
                        </form>
                    </div>
                @else
                    <div class="panel-status-aduan">
                        <i class="bi bi-info-circle-fill"></i>

                        <div>
                            <strong>Status Semasa</strong>
                            <p class="mb-0">
                                @if ($ditolak)
                                    Aduan telah ditolak oleh BPH dan ditandakan sebagai selesai.
                                @elseif ($aduan->cmp_status === 'SELESAI')
                                    Aduan ini telah selesai diproses.
                                @elseif ($aduan->cmp_status === 'DITERIMA')
                                    Aduan telah diterima dan sedang menunggu tindakan KJ.
                                @else
                                    Aduan ini sedang menunggu keputusan BPH.
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    {{-- ===================== TELEFON: bar tindakan melekat ===================== --}}
    @if ($bolehProses)
        <div class="bar-tindakan-apl d-md-none">
            <button type="button" class="btn btn-outline-danger" data-buka-lembaran data-fokus="#cmp_completion_note">
                <i class="bi bi-x-circle me-1"></i>Tolak
            </button>

            <button type="button" class="btn btn-primary" data-terima-cepat>
                <i class="bi bi-check-circle me-1"></i>Terima aduan
            </button>
        </div>

        <div class="ruang-fab d-md-none" aria-hidden="true"></div>
    @elseif ($bolehSenggara)
        <div class="bar-tindakan-apl d-md-none">
            <button type="button" class="btn btn-primary" data-buka-lembaran>
                <i class="bi bi-tools me-1"></i>Kemaskini penyelenggaraan
            </button>
        </div>

        <div class="ruang-fab d-md-none" aria-hidden="true"></div>
    @endif

    @if ($aduan->gambar->isNotEmpty() || $aduan->gambarSiap->isNotEmpty())
        <div
            class="modal fade modal-lightbox-aduan"
            id="modalLightboxAduan"
            tabindex="-1"
            aria-labelledby="tajukLightboxAduan"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <div>
                            <p class="teks-lightbox mb-1">LAMPIRAN ADUAN</p>
                            <h2 class="modal-title h5 fw-bold" id="tajukLightboxAduan">
                                Pratonton Gambar Aduan
                            </h2>
                        </div>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Tutup"
                        ></button>
                    </div>

                    <div class="modal-body p-0">
                        <div class="ruang-lightbox-aduan">
                            <button
                                type="button"
                                class="butang-navigasi-lightbox"
                                data-lightbox-sebelum
                                aria-label="Gambar sebelumnya"
                            >
                                <i class="bi bi-chevron-left"></i>
                            </button>

                            <figure class="gambar-utama-lightbox mb-0">
                                <img
                                    src=""
                                    alt=""
                                    data-lightbox-gambar
                                >

                                <figcaption>
                                    <span data-lightbox-bilangan></span>
                                </figcaption>
                            </figure>

                            <button
                                type="button"
                                class="butang-navigasi-lightbox"
                                data-lightbox-seterusnya
                                aria-label="Gambar seterusnya"
                            >
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection