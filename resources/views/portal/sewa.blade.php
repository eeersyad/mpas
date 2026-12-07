@extends('layouts.awam')

@section('tajuk', 'Aset Untuk Disewa')
@section('kelas_body', 'halaman-portal' . ($paparan === 'peta' ? ' portal-mod-peta' : ''))

@push('kepala')
    @include('portal._pwa')
@endpush

@php
    $pautan = fn (array $ubah) => route('portal.sewa', array_filter(array_merge(['cari' => $cari, 'kategori' => $kategori, 'mukim' => $mukim, 'paparan' => $paparan === 'peta' ? 'peta' : null], $ubah), fn ($v) => $v !== null && $v !== ''));
    $asetPeta = $aset->whereNotNull('lat')->values();
@endphp

@section('kandungan')
    @include('portal._kepala', ['tajukBar' => ''])

    <section class="portal-hero-sewa d-none d-md-block">
        <div class="portal-hero-sewa-dalam">
            <p class="portal-hero-sewa-label"><i class="bi bi-buildings"></i> Portal Aset Awam &middot; Majlis Daerah Marang</p>
            <h1>Aset Untuk Disewa</h1>
            <p class="portal-hero-sewa-teks">Premis dan bangunan milik Majlis Daerah Marang yang tersedia untuk disewa. Cari mengikut nama, kategori atau mukim.</p>
        </div>
    </section>

    <div class="portal-carian-baris" data-portal-melekat>
        <form method="GET" action="{{ route('portal.sewa') }}" class="portal-carian" role="search">
            @if ($kategori !== '')<input type="hidden" name="kategori" value="{{ $kategori }}">@endif
            @if ($mukim !== '')<input type="hidden" name="mukim" value="{{ $mukim }}">@endif
            @if ($paparan === 'peta')<input type="hidden" name="paparan" value="peta">@endif
            <i class="bi bi-search"></i>
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama bangunan, lokasi atau kategori" enterkeyhint="search" autocomplete="off">
            @if ($cari !== '')
                <a href="{{ $pautan(['cari' => null]) }}" class="portal-carian-padam" aria-label="Padam carian"><i class="bi bi-x-circle-fill"></i></a>
            @endif
        </form>
        <button type="button" class="portal-butang-penapis d-md-none" data-bs-toggle="offcanvas" data-bs-target="#lembaranPenapis" aria-label="Penapis"><i class="bi bi-sliders"></i>@if ($mukim !== '' || $kategori !== '')<span class="portal-titik-aktif"></span>@endif</button>
        <form method="GET" action="{{ route('portal.sewa') }}" class="portal-penapis-desktop d-none d-md-flex">
            @foreach (['cari' => $cari, 'paparan' => $paparan === 'peta' ? 'peta' : null] as $k => $v)
                @if ($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
            @endforeach
            <label class="portal-pilih-wrap" title="Kategori">
                <i class="bi bi-tags"></i>
                <select name="kategori" class="form-select portal-pilih-mukim" onchange="this.form.requestSubmit()" aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($senaraiKategori as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($kategori === (string) $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="portal-pilih-wrap" title="Mukim">
                <i class="bi bi-geo-alt"></i>
                <select name="mukim" class="form-select portal-pilih-mukim" onchange="this.form.requestSubmit()" aria-label="Mukim">
                    <option value="">Semua mukim</option>
                    @foreach ($senaraiMukim as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($mukim === (string) $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
        </form>
    </div>

    <div class="portal-atas">
        <div class="portal-kiraan">
            <span><strong>{{ $aset->count() }}</strong> bangunan tersedia @if ($kategori !== '')&middot; {{ $senaraiKategori[$kategori] ?? $kategori }} <a href="{{ $pautan(['kategori' => null]) }}" class="portal-buang-penapis" aria-label="Buang penapis kategori"><i class="bi bi-x-circle-fill"></i></a>@endif @if ($mukim !== '')&middot; {{ $senaraiMukim[$mukim] ?? $mukim }} <a href="{{ $pautan(['mukim' => null]) }}" class="portal-buang-penapis" aria-label="Buang penapis mukim"><i class="bi bi-x-circle-fill"></i></a>@endif</span>
            <div class="portal-togol d-none d-md-inline-flex">
                <a href="{{ $pautan(['paparan' => null]) }}" class="{{ $paparan === 'senarai' ? 'aktif' : '' }}"><i class="bi bi-grid"></i> Senarai</a>
                <a href="{{ $pautan(['paparan' => 'peta']) }}" class="{{ $paparan === 'peta' ? 'aktif' : '' }}"><i class="bi bi-map"></i> Peta</a>
            </div>
        </div>
    </div>

    <div data-zon-hasil>
        @if ($aset->isEmpty())
            <div class="portal-kosong">
                <i class="bi bi-search"></i>
                <p class="mb-1 fw-bold">Tiada bangunan dijumpai</p>
                <small class="text-muted">Cuba ubah carian atau penapis.</small>
                @if ($cari !== '' || $kategori !== '' || $mukim !== '')
                    <a href="{{ route('portal.sewa', $paparan === 'peta' ? ['paparan' => 'peta'] : []) }}" class="btn btn-tema btn-sm mt-3">Set semula penapis</a>
                @endif
            </div>
        @elseif ($paparan === 'peta')
            <div class="portal-peta-wrap">
                <div id="petaPortal" class="portal-peta" data-portal-peta data-aset='@json($asetPeta)'></div>
                <button type="button" class="portal-peta-lokasi" data-lokasi-saya aria-label="Lokasi saya"><i class="bi bi-crosshair"></i></button>
                @if ($aset->count() > $asetPeta->count())
                    <span class="portal-nota-peta"><i class="bi bi-info-circle"></i> {{ $aset->count() - $asetPeta->count() }} bangunan tiada lokasi</span>
                @endif
                <div class="portal-pin-kad" data-pin-kad hidden></div>
            </div>
        @else
            <div class="portal-grid">
                @foreach ($aset as $item)
                    <a href="{{ $item['url'] }}" class="portal-kad">
                        <div class="portal-kad-gambar">
                            @if (count($item['gambar_kecil']))
                                <img src="{{ $item['gambar_kecil'][0] }}" alt="{{ $item['tajuk'] }}" loading="lazy">
                            @else
                                <span class="portal-tiada-gambar"><img src="{{ asset('images/logo-mpas-2.png') }}" alt="MPAS"></span>
                            @endif
                            <span class="portal-lencana">{{ $item['jenis_label'] }}</span>
                            @if (count($item['gambar_kecil']) > 1)
                                <span class="portal-bil-gambar"><i class="bi bi-images"></i> {{ count($item['gambar_kecil']) }}</span>
                            @endif
                        </div>
                        <div class="portal-kad-badan">
                            <h2>{{ $item['tajuk'] }}</h2>
                            @if ($item['alamat'])<p class="portal-kad-alamat"><i class="bi bi-geo-alt"></i> {{ $item['alamat'] }}</p>@endif
                            @if ($item['iklan_mula'] && $item['iklan_tamat'])<p class="portal-kad-tempoh"><i class="bi bi-calendar-event"></i> {{ $item['iklan_mula'] }} – {{ $item['iklan_tamat'] }}</p>@endif
                            <div class="portal-kad-kaki">
                                <span class="badge-tersedia"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                                @if ($item['keluasan_teks'])<small>{{ $item['keluasan_teks'] }}</small>@endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @include('portal._hubungi')

    @include('portal._kaki')

    <button type="button" class="portal-fab" data-bs-toggle="offcanvas" data-bs-target="#lembaranHubungi" aria-label="Hubungi"><i class="bi bi-telephone-fill"></i></button>

    <div class="offcanvas offcanvas-bottom panel-penapis-mobile" tabindex="-1" id="lembaranPenapis" aria-labelledby="lembaranPenapisTajuk">
        <div class="pemegang-panel" aria-hidden="true"></div>
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="lembaranPenapisTajuk">Penapis</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <form method="GET" action="{{ route('portal.sewa') }}" class="borang-penapis-mobile">
            @foreach (['cari' => $cari, 'paparan' => $paparan === 'peta' ? 'peta' : null] as $k => $v)
                @if ($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
            @endforeach
            <div class="offcanvas-body">
                <fieldset class="kumpulan-pill">
                    <legend>Kategori</legend>
                    <div class="senarai-pill">
                        <input type="radio" class="btn-check" name="kategori" id="ppKategoriSemua" value="" autocomplete="off" @checked($kategori === '')>
                        <label class="pill-pilihan" for="ppKategoriSemua">Semua</label>
                        @foreach ($senaraiKategori as $nilai => $label)
                            <input type="radio" class="btn-check" name="kategori" id="ppKategori{{ $loop->index }}" value="{{ $nilai }}" autocomplete="off" @checked($kategori === (string) $nilai)>
                            <label class="pill-pilihan" for="ppKategori{{ $loop->index }}">{{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <fieldset class="kumpulan-pill">
                    <legend>Mukim</legend>
                    <div class="senarai-pill">
                        <input type="radio" class="btn-check" name="mukim" id="ppMukimSemua" value="" autocomplete="off" @checked($mukim === '')>
                        <label class="pill-pilihan" for="ppMukimSemua">Semua</label>
                        @foreach ($senaraiMukim as $nilai => $label)
                            <input type="radio" class="btn-check" name="mukim" id="ppMukim{{ $loop->index }}" value="{{ $nilai }}" autocomplete="off" @checked($mukim === (string) $nilai)>
                            <label class="pill-pilihan" for="ppMukim{{ $loop->index }}">{{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>
            </div>
            <div class="kaki-penapis-mobile">
                <a href="{{ $pautan(['mukim' => null, 'kategori' => null]) }}" class="btn btn-light flex-fill">Set semula</a>
                <button type="submit" class="btn btn-tema flex-fill">Terapkan</button>
            </div>
        </form>
    </div>
@endsection

@push('skrip')
    @include('portal._skrip-asas')
    <script>
        // Carian & penapis tanpa muat semula halaman (paparan senarai). Paparan peta dimuat penuh.
        (() => {
            const ZON = ['.portal-carian-baris', '.portal-atas', '[data-zon-hasil]', '#lembaranPenapis'];
            const hasil = document.querySelector('[data-zon-hasil]');
            if (!hasil || !window.fetch || !window.DOMParser) return;

            let pengawal = null;
            const sama = (url) => url.origin === location.origin && url.pathname === location.pathname;

            const muat = async (alamat, tolak = true) => {
                const url = new URL(alamat, location.href);
                if (url.searchParams.get('paparan') === 'peta' || document.querySelector('[data-portal-peta]')) { location.href = url.href; return; }

                pengawal?.abort();
                pengawal = new AbortController();
                hasil.classList.add('sedang-muat-ajax');

                try {
                    const respons = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' }, credentials: 'same-origin', signal: pengawal.signal });
                    if (!respons.ok) throw new Error('HTTP ' + respons.status);
                    const dokumen = new DOMParser().parseFromString(await respons.text(), 'text/html');

                    document.querySelectorAll('.offcanvas.show').forEach((panel) => bootstrap.Offcanvas.getInstance(panel)?.hide());
                    ZON.forEach((pemilih) => {
                        const lama = document.querySelector(pemilih);
                        const baharu = dokumen.querySelector(pemilih);
                        if (lama && baharu) lama.innerHTML = baharu.innerHTML;
                    });

                    if (tolak) history.pushState({ mpasAjax: true }, '', url.href);
                } catch (ralat) {
                    if (ralat.name !== 'AbortError') location.href = url.href;
                } finally {
                    hasil.classList.remove('sedang-muat-ajax');
                }
            };

            history.replaceState({ mpasAjax: true }, '', location.href);

            document.addEventListener('submit', (event) => {
                const borang = event.target;
                if (event.defaultPrevented || borang.method.toLowerCase() !== 'get') return;
                const url = new URL(borang.action || location.href, location.href);
                if (!sama(url)) return;
                event.preventDefault();
                url.search = new URLSearchParams([...new FormData(borang)].filter(([, nilai]) => typeof nilai === 'string')).toString();
                muat(url.href);
            });

            document.addEventListener('click', (event) => {
                const pautan = event.target.closest('a[href]');
                if (!pautan || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || pautan.target || pautan.getAttribute('href').startsWith('#')) return;
                const url = new URL(pautan.href, location.href);
                if (!sama(url)) return;
                event.preventDefault();
                muat(url.href);
            });

            window.addEventListener('popstate', (event) => { if (event.state?.mpasAjax) muat(location.href, false); });
        })();
    </script>
    <script>
        (() => {
            const bar = document.querySelector('[data-portal-melekat]');
            if (!bar) return;
            const kemaskini = () => {
                const atas = parseFloat(getComputedStyle(bar).top) || 0;
                bar.classList.toggle('sedang-melekat', getComputedStyle(bar).position === 'sticky' && bar.getBoundingClientRect().top <= atas + 1 && window.scrollY > 0);
            };
            window.addEventListener('scroll', kemaskini, { passive: true });
            kemaskini();
        })();
    </script>
    <script>
        (() => {
            const el = document.querySelector('[data-portal-peta]');
            if (!el || !window.L) return;

            const aset = JSON.parse(el.dataset.aset || '[]');
            const logoMpas = @json(asset('images/logo-mpas-2.png'));
            const kad = document.querySelector('[data-pin-kad]');
            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            const jalan = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' });
            const satelit = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Esri' });
            const peta = L.map(el, { layers: [jalan], zoomControl: false }).setView([5.205, 103.205], 11);
            L.control.zoom({ position: 'topright' }).addTo(peta);
            L.control.layers({ 'Jalan': jalan, 'Satelit': satelit }, null, { position: 'topright' }).addTo(peta);

            let pinAktif = null;
            const tutupKad = () => { kad.hidden = true; pinAktif?.getElement()?.classList.remove('aktif'); pinAktif = null; };

            const titik = aset.map((a) => {
                const ikon = L.divIcon({ className: 'portal-penanda', html: '<svg viewBox="0 0 32 42" width="32" height="42"><path d="M16 1C7.7 1 1 7.6 1 15.8 1 27 16 41 16 41s15-14 15-25.2C31 7.6 24.3 1 16 1z" fill="' + (a.jenis === 'tanah' ? '#c77d16' : '#168a7e') + '" stroke="#fff" stroke-width="2"/><circle cx="16" cy="15.5" r="5.5" fill="#fff"/></svg>', iconSize: [32, 42], iconAnchor: [16, 41] });
                const pin = L.marker([a.lat, a.lng], { icon: ikon }).addTo(peta);
                pin.on('click', () => {
                    pinAktif?.getElement()?.classList.remove('aktif');
                    pinAktif = pin;
                    pin.getElement()?.classList.add('aktif');
                    const gambar = a.gambar_kecil.length
                        ? '<img src="' + esc(a.gambar_kecil[0]) + '" alt="">'
                        : '<span class="portal-tiada-gambar"><img src="' + logoMpas + '" alt="MPAS"></span>';
                    kad.innerHTML =
                        '<button type="button" class="portal-pin-kad-tutup" aria-label="Tutup"><i class="bi bi-x"></i></button>' +
                        '<a href="' + esc(a.url) + '" class="portal-pin-kad-isi"><div class="portal-pin-kad-gambar">' + gambar + '</div>' +
                        '<div class="portal-pin-kad-teks"><span class="portal-popup-jenis">' + esc(a.jenis_label) + '</span><strong>' + esc(a.tajuk) + '</strong>' +
                        (a.alamat ? '<small>' + esc(a.alamat) + '</small>' : '') + '</div></a>' +
                        '<div class="portal-pin-kad-butang"><a href="' + esc(a.url) + '" class="btn btn-tema btn-sm">Lihat butiran</a>' +
                        '<a href="' + esc(a.google_maps) + '" target="_blank" rel="noopener" class="btn btn-outline-tema btn-sm"><i class="bi bi-sign-turn-right"></i> Navigasi</a></div>';
                    kad.hidden = false;
                    kad.querySelector('.portal-pin-kad-tutup').addEventListener('click', tutupKad);
                    peta.panTo([a.lat, a.lng]);
                });
                return [a.lat, a.lng];
            });

            peta.on('click', tutupKad);
            if (titik.length) peta.fitBounds(titik, { padding: [50, 50], maxZoom: 15 });

            let pinSaya = null;
            document.querySelector('[data-lokasi-saya]')?.addEventListener('click', () => {
                if (!navigator.geolocation) return;
                navigator.geolocation.getCurrentPosition((p) => {
                    const ll = [p.coords.latitude, p.coords.longitude];
                    pinSaya?.remove();
                    pinSaya = L.circleMarker(ll, { radius: 8, color: '#fff', weight: 3, fillColor: '#2563eb', fillOpacity: 1 }).addTo(peta);
                    peta.setView(ll, 14);
                }, () => Swal.fire({ icon: 'info', title: 'Lokasi tidak dapat dikesan', text: 'Sila benarkan akses lokasi pada pelayar.', confirmButtonColor: '#168A7E' }), { enableHighAccuracy: true, timeout: 10000 });
            });
        })();
    </script>
@endpush
