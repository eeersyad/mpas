@extends('layouts.utama')

@section('tajuk', 'Akses ' . $pengguna->usr_name)

@section('kandungan')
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
            <a href="{{ route('tetapan.akses', ['tab' => 'pengguna']) }}" class="pautan-kembali-akses"><i class="bi bi-arrow-left"></i>Senarai pengguna</a>

            <form method="POST" action="{{ route('tetapan.akses.pengguna', $pengguna) }}" class="kad-data kad-tetapan p-0">
                @csrf
                @method('PUT')

                <div class="kepala-pengguna-akses">
                    <span class="avatar-apl besar">{{ strtoupper(mb_substr($pengguna->usr_name, 0, 2)) }}</span>
                    <div class="min-w-0 flex-grow-1">
                        <h2 class="h5 fw-bold mb-1 text-truncate">{{ $pengguna->usr_name }}</h2>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="lencana-peranan {{ strtolower($pengguna->usr_level) }}">{{ $pengguna->usr_level }}</span>
                            <small class="text-secondary">{{ $namaPerananPengguna }}</small>
                            @if ($pengguna->usr_status !== 'ACTIVE')
                                <span class="lencana-jadual merah">Tidak aktif</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="nota-akses-pengguna">
                    <i class="bi bi-info-circle"></i>
                    <span>Biarkan <strong>Ikut peranan</strong> untuk guna akses lalai {{ $pengguna->usr_level }}. Pilih nilai lain hanya jika pengguna ini perlu berbeza.</span>
                </div>

                @foreach ($baris as $kodModul => $m)
                    <div class="baris-modul-akses">
                        <div class="maklumat-modul-akses">
                            <span class="ikon-modul-akses"><i class="bi {{ $m['ikon'] }}"></i></span>
                            <span class="min-w-0">
                                <strong>{{ $m['label'] }}</strong>
                                @if ($m['jenis'] !== 'senarai')
                                    <small>Akses semasa: <b>{{ $m['tahapBerkesan'] }}</b></small>
                                @else
                                    <small>Pilih laporan yang boleh dijana</small>
                                @endif
                            </span>
                        </div>

                        @if ($m['jenis'] !== 'senarai')
                            <div @class(['segmen-akses lebar', 'dua' => $m['jenis'] === 'asas']) role="radiogroup" aria-label="{{ $m['label'] }}">
                                <input type="radio" class="btn-check" name="tahap[{{ $kodModul }}]" id="tahap-{{ $kodModul }}-IKUT" value="IKUT" @checked($m['tahapSemasa'] === 'IKUT')>
                                <label for="tahap-{{ $kodModul }}-IKUT" class="ikut">Ikut peranan <span>({{ $m['tahapLalai'] }})</span></label>
                                @foreach ($m['pilihan'] as $nilai => $label)
                                    <input type="radio" class="btn-check" name="tahap[{{ $kodModul }}]" id="tahap-{{ $kodModul }}-{{ $nilai }}" value="{{ $nilai }}" @checked($m['tahapSemasa'] === $nilai)>
                                    <label for="tahap-{{ $kodModul }}-{{ $nilai }}" class="{{ strtolower($nilai) }}">{{ $label }}</label>
                                @endforeach
                            </div>
                        @endif

                        @if ($m['tambahan'] !== [])
                            <div @class(['senarai-tambahan-pengguna', 'grid' => $m['jenis'] === 'senarai'])>
                                @foreach ($m['tambahan'] as $kunci => $t)
                                    <div class="baris-tambahan-pengguna">
                                        <span class="small">
                                            <i @class(['bi me-1', 'bi-check-circle-fill text-success' => $t['berkesan'], 'bi-dash-circle text-secondary' => ! $t['berkesan']])></i>{{ $t['label'] }}
                                        </span>
                                        <div class="segmen-akses kecil" role="radiogroup" aria-label="{{ $t['label'] }}">
                                            @foreach (['IKUT' => 'Ikut (' . $t['lalai'] . ')', 'YA' => 'Ya', 'TIDAK' => 'Tidak'] as $nilai => $label)
                                                <input type="radio" class="btn-check" name="tambahan[{{ $kunci }}]" id="tambahan-{{ $kunci }}-{{ $nilai }}" value="{{ $nilai }}" @checked($t['semasa'] === $nilai)>
                                                <label for="tambahan-{{ $kunci }}-{{ $nilai }}" class="{{ $nilai === 'IKUT' ? 'ikut' : ($nilai === 'YA' ? 'ubah' : 'tiada') }}">{{ $label }}</label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="kaki-akses px-3 pb-3">
                    <button type="button" class="btn btn-light" data-tetapkan-ikut-peranan><i class="bi bi-arrow-counterclockwise me-1"></i>Set semula ikut peranan</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-floppy me-2"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('skrip')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelector('[data-tetapkan-ikut-peranan]')?.addEventListener('click', (e) => {
                const borang = e.currentTarget.closest('form');

                borang.querySelectorAll('input[type="radio"][value="IKUT"]').forEach((radio) => {
                    radio.checked = true;
                });

            });
        });
    </script>
@endpush
