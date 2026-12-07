@extends('layouts.awam')

@section('tajuk', __('Semak Status Aduan'))
@section('dwibahasa', true)
@section('kelas_body', 'halaman-aduan-apl halaman-portal-desktop')

@section('kandungan')
    <div class="bar-aduan-apl d-md-none">
        <a href="{{ route('portal.sewa') }}" class="butang-kembali-apl" data-kembali aria-label="{{ __('Kembali') }}"><i class="bi bi-arrow-left"></i></a>
        <button type="button" class="butang-kembali-bar" onclick="history.back()" aria-label="{{ __('Kembali') }}"><i class="bi bi-arrow-left"></i></button>
        <img src="{{ asset('images/logo-mpas-2.png') }}" alt="MPAS">
    </div>

    @include('portal._kepala', ['tajukBar' => ''])

    <section class="portal-hero-sewa d-none d-md-block">
        <div class="portal-hero-sewa-dalam">
            <p class="portal-hero-sewa-label"><i class="bi bi-clipboard-check"></i> {{ __('Portal Aset Awam') }} &middot; Majlis Daerah Marang</p>
            <h1>{{ __('Semak Status Aduan') }}</h1>
            <p class="portal-hero-sewa-teks">{{ __('Ikuti perkembangan aduan aset bangunan yang telah anda buat menggunakan no. rujukan dan alamat emel.') }}</p>
        </div>
    </section>

    <div class="row justify-content-center status-aduan-susun">
        <div class="col-12 col-md-10 col-lg-12">
            <header class="awam-hero mb-4 d-md-none">
                <div class="awam-logo mb-3">
                    <img src="{{ asset('images/logo-mpas-2.png') }}" alt="Logo MPAS">
                </div>

                <div class="maklumat-aset-awam">
                    <h1>{{ __('Semak Status Aduan') }}</h1>
                    <p class="alamat-aset-awam">
                        <i class="bi bi-building"></i>
                        <span>{{ __('Majlis Daerah Marang · Aduan aset bangunan') }}</span>
                    </p>
                </div>
            </header>

            <div class="row g-0 g-lg-4">
            <div class="col-12 col-lg-7">
            <section class="kad-awam borang-awam">
                <div class="kepala-borang-awam mb-4">
                    <span class="ikon-borang-awam">
                        <i class="bi bi-search"></i>
                    </span>

                    <div>
                        <p class="teks-kecil mb-1">{{ __('SEMAKAN ADUAN') }}</p>
                        <h2 class="h5 fw-bold mb-1">{{ __('Maklumat Aduan') }}</h2>
                        <p class="text-secondary small mb-0">{{ __('Masukkan no. rujukan dan alamat emel yang digunakan semasa membuat aduan.') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('aduan.status.cari') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="rujukan" class="form-label fw-semibold">{{ __('No. Rujukan Aduan') }} <span class="text-danger">*</span></label>

                        <div class="medan-ikon-awam">
                            <i class="bi bi-hash" aria-hidden="true"></i>
                            <input id="rujukan" type="text" name="rujukan" class="form-control text-uppercase @error('rujukan') is-invalid @enderror" value="{{ old('rujukan') }}" placeholder="{{ __('Contoh: ADU-2026-00042') }}" maxlength="20" autocomplete="off" autocapitalize="characters" required>
                        </div>

                        @error('rujukan')
                            @if (! old('rujukan'))
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @endif
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="emel" class="form-label fw-semibold">{{ __('Alamat Emel') }} <span class="text-danger">*</span></label>

                        <div class="medan-ikon-awam">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <input id="emel" type="email" name="emel" class="form-control @error('emel') is-invalid @enderror" value="{{ old('emel') }}" placeholder="nama@email.com" maxlength="150" autocomplete="email" inputmode="email" required>
                        </div>

                        @error('emel')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="bar-hantar-aduan">
                        <button type="submit" class="btn btn-utama w-100 butang-hantar-awam butang-hantar-aduan">
                            <i class="bi bi-search me-2"></i>{{ __('Semak Status') }}
                        </button>
                    </div>
                </form>
            </section>

            </div>

            <div class="col-12 col-lg-5">
            <section class="kad-awam mt-4 mt-lg-0 nota-status-awam">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>{{ __('Di mana no. rujukan aduan?') }}</strong>
                    <p class="mb-0">{{ __('No. rujukan dihantar ke emel anda sejurus selepas aduan dibuat. Emel yang sama juga mengandungi pautan terus ke halaman status aduan.') }}</p>
                </div>
            </section>

            <section class="kad-awam status-aliran-awam d-none d-md-block">
                <h2>{{ __('Peringkat aduan') }}</h2>
                <ol>
                    <li><span><i class="bi bi-inbox"></i></span><div><strong>{{ __('Baru') }}</strong><small>{{ __('Aduan diterima oleh sistem') }}</small></div></li>
                    <li><span><i class="bi bi-check2-circle"></i></span><div><strong>{{ __('Diterima') }}</strong><small>{{ __('Aduan disahkan oleh pegawai') }}</small></div></li>
                    <li><span><i class="bi bi-tools"></i></span><div><strong>{{ __('Dalam Penyelenggaraan') }}</strong><small>{{ __('Kerja pembaikan sedang dijalankan') }}</small></div></li>
                    <li><span><i class="bi bi-patch-check"></i></span><div><strong>{{ __('Selesai') }}</strong><small>{{ __('Kerja pembaikan telah siap') }}</small></div></li>
                </ol>
            </section>
            </div>
            </div>
        </div>
    </div>

    @include('portal._kaki')
    @if ($errors->has('rujukan') && old('rujukan'))
        <script>
            // Aduan tidak dijumpai: popup kecil gaya aplikasi
            window.addEventListener('load', () => {
                Swal.fire({
                    icon: 'error',
                    title: @json(__('Aduan tidak dijumpai')),
                    text: @json($errors->first('rujukan')),
                    width: 320,
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#168A7E',
                    customClass: { popup: 'popup-kecil-apl' },
                });
            });
        </script>
    @endif

    <script>
        // Butang kembali: ingat halaman asal (cth. pautan aduan atau /awam) semasa mula masuk ke semakan status.
        // Percubaan semakan yang gagal tidak menukar halaman asal.
        (() => {
            const kunci = 'mpasAsalSemakStatus';
            const rujuk = document.referrer;

            try {
                if (rujuk && new URL(rujuk).origin === location.origin && !new URL(rujuk).pathname.startsWith('/status-aduan')) {
                    sessionStorage.setItem(kunci, rujuk);
                }
            } catch (e) {}

            // Hantar semakan tanpa muat semula halaman: semakan gagal tidak menambah sejarah browser
            const borang = document.querySelector('form[action="{{ route('aduan.status.cari') }}"]');
            borang?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const butang = borang.querySelector('[type="submit"]');
                const asalButang = butang.innerHTML;
                butang.disabled = true;
                butang.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>' + @json(__('Menyemak...'));

                try {
                    const jawapan = await fetch(borang.action, { method: 'POST', body: new FormData(borang), headers: { 'Accept': 'text/html' }, credentials: 'same-origin' });
                    const destinasi = new URL(jawapan.url);

                    if (destinasi.pathname.startsWith('/status-aduan/')) {
                        location.href = jawapan.url;
                        return;
                    }

                    const html = new DOMParser().parseFromString(await jawapan.text(), 'text/html');
                    const ralatRujukan = html.querySelector('#rujukan.is-invalid') ? (html.querySelector('#rujukan')?.closest('.mb-3')?.querySelector('.invalid-feedback')?.textContent.trim()) : null;
                    const ralatEmel = html.querySelector('#emel')?.closest('.mb-4')?.querySelector('.invalid-feedback')?.textContent.trim();
                    const tokenBaru = html.querySelector('input[name="_token"]')?.value;
                    if (tokenBaru) borang.querySelector('input[name="_token"]').value = tokenBaru;

                    Swal.fire({
                        icon: 'error',
                        title: (ralatEmel || ralatRujukan) ? @json(__('Maklumat tidak lengkap')) : @json(__('Aduan tidak dijumpai')),
                        text: ralatEmel || ralatRujukan || @json(__('Sila semak no. rujukan dan alamat emel.')),
                        width: 320,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#168A7E',
                        customClass: { popup: 'popup-kecil-apl' },
                    });
                } catch (e) {
                    borang.submit();
                    return;
                } finally {
                    butang.disabled = false;
                    butang.innerHTML = asalButang;
                }
            });

            document.querySelector('[data-kembali]')?.addEventListener('click', (event) => {
                let asal = null;
                try { asal = sessionStorage.getItem(kunci); } catch (e) {}

                if (asal) {
                    event.preventDefault();
                    location.href = asal;
                }
            });
        })();
    </script>
@endsection
