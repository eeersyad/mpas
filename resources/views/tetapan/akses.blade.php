@extends('layouts.utama')

@section('tajuk', 'Tetapan Akses Pengguna')

@section('kandungan')
    @php
        $tabAktif = request('tab') === 'pengguna' ? 'pengguna' : 'peranan';
    @endphp

    <div class="hero-tetapan mb-4 d-none d-md-block">
        <p class="teks-kecil mb-1">PENGURUSAN SISTEM</p>
        <h1 class="tajuk-halaman mb-2">Tetapan</h1>
        <p class="teks-penerangan mb-0 d-none d-md-block">Urus konfigurasi dan akses sistem.</p>
    </div>

    @include('tetapan._bar-apl', ['tajuk' => 'Akses Pengguna'])

    <div class="row g-4 pusat-tetapan">
        <div class="col-12 col-lg-3 d-none d-md-block">
            @include('tetapan.menu')
        </div>

        <div class="col-12 col-lg-9">
            <div class="kepala-akses mb-3">
                <div class="min-w-0">
                    <h2 class="h5 fw-bold mb-1">Akses Pengguna</h2>
                    <p class="mb-0 text-secondary small">Tetapkan akses lalai bagi setiap peranan. Beri pengecualian kepada pengguna tertentu jika perlu.</p>
                </div>

                <div class="tab-akses" role="tablist">
                    <button type="button" @class(['active' => $tabAktif === 'peranan']) data-bs-toggle="tab" data-bs-target="#tabPeranan" role="tab"><i class="bi bi-diagram-3"></i>Peranan</button>
                    <button type="button" @class(['active' => $tabAktif === 'pengguna']) data-bs-toggle="tab" data-bs-target="#tabPengguna" role="tab"><i class="bi bi-person-gear"></i>Pengguna @if ($jumlahPengecualian > 0)<span class="kiraan-tab-akses">{{ $jumlahPengecualian }}</span>@endif</button>
                </div>
            </div>

            <div class="tab-content">
                {{-- ===================== TAB: PERANAN ===================== --}}
                <div @class(['tab-pane fade', 'show active' => $tabAktif === 'peranan']) id="tabPeranan" role="tabpanel">
                    <form method="POST" action="{{ route('tetapan.akses.peranan') }}" class="susun-akses-peranan">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="peranan_aktif" value="{{ $perananAktif }}" data-peranan-aktif>

                        <nav class="senarai-peranan-akses" role="tablist" aria-label="Peranan">
                            @foreach ($peranan as $kod => $item)
                                <button type="button" @class(['pilihan-peranan-akses', 'active' => $kod === $perananAktif]) data-bs-toggle="tab" data-bs-target="#peranan{{ $kod }}" data-kod-peranan="{{ $kod }}" role="tab">
                                    <span class="kod-peranan-akses {{ strtolower($kod) }}">{{ $kod }}</span>
                                    <span class="teks-peranan-akses">
                                        <strong title="{{ $item['nama'] }}">{{ $item['nama'] }}</strong>
                                        <small>{{ $item['bilangan'] }} pengguna</small>
                                    </span>
                                </button>
                            @endforeach
                        </nav>

                        <div class="tab-content">
                            @foreach ($peranan as $kod => $item)
                                <div @class(['tab-pane fade', 'show active' => $kod === $perananAktif]) id="peranan{{ $kod }}" role="tabpanel">
                                    <div class="kad-data kad-tetapan p-0 mb-3">
                                        <div class="kepala-panel-akses">
                                            <h3 class="h6 fw-bold mb-0">Modul</h3>
                                            <small class="text-secondary">Akses lalai untuk semua pengguna {{ $item['nama'] }}</small>
                                        </div>

                                        @foreach ($modul as $kodModul => $m)
                                            @continue($m['jenis'] === 'senarai')
                                            <div class="baris-modul-akses">
                                                <div class="maklumat-modul-akses">
                                                    <span class="ikon-modul-akses"><i class="bi {{ $m['ikon'] }}"></i></span>
                                                    <span class="min-w-0">
                                                        <strong>{{ $m['label'] }}</strong>
                                                        <small>{{ $m['penerangan'] }}</small>
                                                    </span>
                                                </div>

                                                <div @class(['segmen-akses', 'dua' => $m['jenis'] === 'asas']) role="radiogroup" aria-label="{{ $m['label'] }} untuk {{ $kod }}">
                                                    @foreach ($tahap as $nilai => $label)
                                                        @continue($m['jenis'] === 'asas' && $nilai === \App\Support\Akses::UBAH)
                                                            <input type="radio" class="btn-check" name="akses[{{ $kod }}][tahap][{{ $kodModul }}]" id="akses-{{ $kod }}-{{ $kodModul }}-{{ $nilai }}" value="{{ $nilai }}" @checked($item['tahap'][$kodModul] === $nilai)>
                                                            <label for="akses-{{ $kod }}-{{ $kodModul }}-{{ $nilai }}" class="{{ strtolower($nilai) }}">{{ $label }}</label>
                                                    @endforeach
                                                </div>

                                                @if ($m['tambahan'] !== [])
                                                    <div class="tambahan-modul-akses">
                                                        @foreach ($m['tambahan'] as $kunci => $labelTambahan)
                                                            <div class="form-check form-switch suis-akses">
                                                                <input type="checkbox" class="form-check-input" role="switch" name="akses[{{ $kod }}][tambahan][]" id="akses-{{ $kod }}-{{ $kunci }}" value="{{ $kunci }}" @checked(in_array($kunci, $item['set'], true))>
                                                                <label class="form-check-label" for="akses-{{ $kod }}-{{ $kunci }}">{{ $labelTambahan }}</label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                    @foreach ($modul as $kodModul => $m)
                                        @continue($m['jenis'] !== 'senarai')
                                        <div class="kad-data kad-tetapan p-0">
                                            <div class="kepala-panel-akses d-flex align-items-center gap-2">
                                                <span class="ikon-modul-akses"><i class="bi {{ $m['ikon'] }}"></i></span>
                                                <div>
                                                    <h3 class="h6 fw-bold mb-0">{{ $m['label'] }}</h3>
                                                    <small class="text-secondary">{{ $m['penerangan'] }}</small>
                                                </div>
                                            </div>

                                            <div class="grid-laporan-akses">
                                                @foreach ($m['tambahan'] as $kunci => $labelTambahan)
                                                    <div class="form-check form-switch suis-akses">
                                                        <input type="checkbox" class="form-check-input" role="switch" name="akses[{{ $kod }}][tambahan][]" id="akses-{{ $kod }}-{{ $kunci }}" value="{{ $kunci }}" @checked(in_array($kunci, $item['set'], true))>
                                                        <label class="form-check-label" for="akses-{{ $kod }}-{{ $kunci }}">{{ $labelTambahan }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach

                            <div class="kaki-akses bar-simpan-akses">
                                <p class="small text-secondary mb-0"><i class="bi bi-shield-lock me-1"></i>Super Admin sentiasa ada akses penuh. Isi pemeriksaan memerlukan Aset Bangunan = Lihat &amp; Ubah.</p>
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-floppy me-2"></i>Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>

                {{-- ===================== TAB: PENGGUNA ===================== --}}
                <div @class(['tab-pane fade', 'show active' => $tabAktif === 'pengguna']) id="tabPengguna" role="tabpanel">
                    <div class="kad-data kad-tetapan p-0">
                        <div class="alat-akses-pengguna">
                            <div class="cari-akses-pengguna">
                                <i class="bi bi-search"></i>
                                <input type="search" class="form-control" placeholder="Cari nama pengguna" data-cari-akses-pengguna aria-label="Cari pengguna">
                            </div>

                            <select class="form-select" data-tapis-peranan-akses aria-label="Tapis peranan">
                                <option value="">Semua peranan</option>
                                @foreach ($peranan as $kod => $item)
                                    <option value="{{ $kod }}">{{ $kod }} · {{ $item['nama'] }}</option>
                                @endforeach
                            </select>

                            <label class="form-check form-switch mb-0 suis-tapis-akses">
                                <input type="checkbox" class="form-check-input" role="switch" data-tapis-pengecualian-akses>
                                <span class="small">Ada pengecualian</span>
                            </label>
                        </div>

                        <div class="table-responsive">
                            <table class="table jadual-pengguna-akses align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Pengguna</th>
                                        <th>Peranan</th>
                                        <th>Akses</th>
                                        <th class="text-end"><span class="visually-hidden">Tindakan</span></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($pengguna as $item)
                                        @php
                                            $u = $item['model'];
                                        @endphp
                                        <tr class="baris-akses-pengguna" data-nama="{{ strtolower($u->usr_name) }}" data-peranan="{{ $u->usr_level }}" data-pengecualian="{{ $item['bilangan'] > 0 ? 1 : 0 }}">
                                            <td>
                                                <div class="d-flex align-items-center gap-2 min-w-0">
                                                    <span class="avatar-apl">{{ strtoupper(mb_substr($u->usr_name, 0, 2)) }}</span>
                                                    <span class="min-w-0">
                                                        <strong class="d-block text-truncate">{{ $u->usr_name }}</strong>
                                                        @if ($u->usr_status !== 'ACTIVE')
                                                            <small class="text-danger">Tidak aktif</small>
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                            <td><span class="lencana-peranan {{ strtolower($u->usr_level) }}">{{ $u->usr_level }}</span></td>
                                            <td>
                                                @if ($item['bilangan'] > 0)
                                                    <span class="cip-pengecualian"><i class="bi bi-sliders2"></i>{{ $item['ringkasan'] }}</span>
                                                @else
                                                    <span class="text-secondary small">Ikut peranan</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('tetapan.akses.pengguna.edit', $u) }}" class="btn btn-sm btn-light butang-urus-akses">Urus<i class="bi bi-chevron-right ms-1"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="p-4 text-center text-secondary">Tiada pengguna selain Super Admin.</td>
                                        </tr>
                                    @endforelse

                                    <tr class="baris-kosong-akses" hidden>
                                        <td colspan="4" class="p-4 text-center text-secondary">Tiada pengguna sepadan.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('skrip')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Ingat peranan aktif supaya kembali ke tab sama selepas simpan
            document.querySelectorAll('[data-kod-peranan]').forEach((butang) => {
                butang.addEventListener('shown.bs.tab', () => {
                    document.querySelector('[data-peranan-aktif]').value = butang.dataset.kodPeranan;
                });
            });

            // Tapis senarai pengguna
            const cari = document.querySelector('[data-cari-akses-pengguna]');
            const peranan = document.querySelector('[data-tapis-peranan-akses]');
            const pengecualian = document.querySelector('[data-tapis-pengecualian-akses]');

            const tapis = () => {
                const kata = cari.value.trim().toLowerCase();
                let ada = 0;

                document.querySelectorAll('.baris-akses-pengguna').forEach((baris) => {
                    const padan = (kata === '' || baris.dataset.nama.includes(kata))
                        && (peranan.value === '' || baris.dataset.peranan === peranan.value)
                        && (! pengecualian.checked || baris.dataset.pengecualian === '1');

                    baris.hidden = ! padan;
                    ada += padan ? 1 : 0;
                });

                document.querySelector('.baris-kosong-akses').hidden = ada > 0;
            };

            [cari, peranan, pengecualian].forEach((el) => el?.addEventListener('input', tapis));
        });
    </script>
@endpush
