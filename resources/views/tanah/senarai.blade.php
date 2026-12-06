@extends('layouts.utama')

@section('tajuk', 'Aset Tanah')

@section('kandungan')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <p class="teks-kecil mb-1 d-none d-md-block">PENGURUSAN ASET</p>
            <h1 class="tajuk-halaman mb-2">Aset Tanah <span class="lencana-bilangan-tajuk d-md-none">{{ number_format($tanah->total()) }}</span></h1>
            <p class="teks-penerangan mb-0 d-none d-md-block">
                Senarai aset tanah yang telah didaftarkan.
            </p>
        </div>

        @can('tanah.ubah')
            <a href="{{ route('tanah.create') }}" class="btn btn-primary px-3 py-2 d-none d-md-inline-block">
                <i class="bi bi-plus-circle-fill me-2"></i>Daftar Aset Tanah
            </a>
        @endcan
    </div>

    <form
        method="GET"
        class="panel-penapis mb-4 d-none d-md-block"
        data-penapis-automatik
    >
        <input type="hidden" name="had" value="{{ request('had', 15) }}">

        <div class="row g-3 align-items-end">
            <div class="col-12 col-xl">
                <label for="cariTanah" class="label-penapis">
                    <i class="bi bi-search"></i> Carian Aset
                </label>

                <input
                    type="search"
                    id="cariTanah"
                    name="cari"
                    value="{{ request('cari') }}"
                    class="form-control kawalan-penapis"
                    placeholder="No. rujukan, lot, lokasi atau hakmilik..."
                >
            </div>

            <div class="col-12 col-md-4 col-xl-2">
                <label for="statusHakmilik" class="label-penapis">
                    <i class="bi bi-file-earmark-text"></i> Status Hakmilik
                </label>

                <select
                    id="statusHakmilik"
                    name="status_hakmilik"
                    class="form-select kawalan-penapis"
                >
                    <option value="">Semua Status</option>

                    @foreach (['HAKMILIK', 'RIZAB', 'STRATA', 'LAIN_LAIN'] as $status)
                        <option value="{{ $status }}" @selected(request('status_hakmilik') === $status)>
                            {{ \App\Support\Paparan::label($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-xl-2">
                <label for="statusTanah" class="label-penapis">
                    <i class="bi bi-key"></i> Status Tanah
                </label>

                <select
                    id="statusTanah"
                    name="status_tanah"
                    class="form-select kawalan-penapis"
                >
                    <option value="">Semua Status</option>

                    @foreach ($senaraiStatusTanah->filter->aktif() as $nilai => $status)
                        <option value="{{ $nilai }}" @selected(request('status_tanah') === $nilai)>
                            {{ $status->sts_label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 col-xl-2">
                <label for="mukimTanah" class="label-penapis">
                    <i class="bi bi-geo-alt"></i> Mukim
                </label>

                <select id="mukimTanah" name="mukim" class="form-select kawalan-penapis">
                    <option value="">Semua Mukim</option>

                    @foreach ($senaraiMukim as $kodMukim => $namaMukim)
                        <option value="{{ $kodMukim }}" @selected(request('mukim') === $kodMukim)>{{ $namaMukim }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-xl-auto">
                <div class="d-flex gap-2 tindakan-penapis">
                    <a
                        href="{{ route('tanah.index') }}"
                        class="btn btn-outline-secondary"
                        title="Tetapkan semula penapis"
                        aria-label="Tetapkan semula penapis"
                    >
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span class="d-xl-none">Semula</span>
                    </a>
                </div>
            </div>
        </div>
    </form>

    @php
        // Penapis untuk paparan telefon (bottom sheet)
        $penapisMobile = [
            'status_hakmilik' => ['label' => 'Status Hakmilik', 'pilihan' => ['HAKMILIK', 'RIZAB', 'STRATA', 'LAIN_LAIN']],
            'status_tanah' => ['label' => 'Status Tanah', 'pilihan' => $senaraiStatusTanah->filter->aktif()->map->sts_label->all()],
            'mukim' => ['label' => 'Mukim', 'pilihan' => $senaraiMukim],
        ];
    @endphp

    <x-penapis-mobile placeholder="Cari no. rujukan, lot atau lokasi..." :penapis="$penapisMobile" :susun="['rujukan' => 'No. Rujukan', 'lot' => 'No. Lot', 'lokasi' => 'Lokasi', 'keluasan' => 'Keluasan']" :url-semula="route('tanah.index')" />

    <div class="kad-data">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 jadual-sistem jadual-tanah" data-kad-apl="sembunyi|meta|tajuk=Lot|meta=No. fail:|sub|meta=Keluasan:|lencana|lencana|tindakan">
                <thead>
                    <tr>
                        <th>Bil.</th>
                        <th><x-susun medan="rujukan" label="No. Rujukan" /></th>
                        <th><x-susun medan="lot" label="No. Lot" /></th>
                        <th><x-susun medan="no_fail" label="No. Fail" /></th>
                        <th><x-susun medan="lokasi" label="Lokasi" /></th>
                        <th><x-susun medan="keluasan" label="Keluasan" /></th>
                        <th><x-susun medan="status_hakmilik" label="Status Hakmilik" /></th>
                        <th><x-susun medan="status_tanah" label="Status Tanah" /></th>
                        <th class="text-end">Tindakan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tanah as $item)
                        <tr
                            class="baris-boleh-klik"
                            data-baris-butiran
                            data-url="{{ route('tanah.butiran', $item) }}"
                            tabindex="0"
                            role="button"
                            aria-label="Lihat butiran {{ $item->asl_lot_no }}"
                        >
                            <td>{{ $tanah->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">
                                {{ $item->asl_ref_no }}
                                @if ($item->asl_mukim)
                                    <div class="baris-mukim"><span class="lencana-jadual mukim"><i class="bi bi-pin-map" aria-hidden="true"></i> {{ \App\Support\Paparan::label($item->asl_mukim) }}</span></div>
                                @endif
                            </td>
                            <td>{{ $item->asl_lot_no }}</td>
                            <td
                                class="teks-no-fail"
                                title="{{ $item->asl_no_file }}"
                            >
                                {{ $item->asl_no_file ?: '-' }}
                            </td>
                            <td>{{ $item->asl_location }}</td>
                            <td>{{ number_format($item->asl_land_size, 2) }} m²</td>
                            <td>
                                <span class="lencana-jadual biru">
                                    {{ \App\Support\Paparan::label($item->asl_status_hakmilik) }}
                                </span>
                            </td>

                            @php
                                $statusTanah = $senaraiStatusTanah->get($item->asl_status_tanah);
                            @endphp

                            <td>
                                <span class="lencana-jadual {{ $statusTanah?->kelasWarna() ?? 'kelabu' }}" style="{{ $statusTanah?->gayaWarna() }}">
                                    {{ $statusTanah?->sts_label ?? \App\Support\Paparan::label($item->asl_status_tanah) }}
                                </span>
                            </td>
                            <td class="text-end">
                                {{-- Menu titik tiga (telefon) --}}
                                <div class="dropdown d-md-none">
                                    <button type="button" class="btn butang-menu-kad" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Pilihan tindakan">
                                        <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end menu-kad">
                                        <li><button type="button" class="dropdown-item" data-buka-butiran-kad><i class="bi bi-eye" aria-hidden="true"></i>Lihat butiran</button></li>
                                        @include('pdf._item-muat-turun-apl', ['jenis' => 'tanah', 'aset' => $item])
                                        @can('tanah.ubah')
                                            <li><a class="dropdown-item" href="{{ route('tanah.edit', $item) }}"><i class="bi bi-pencil-square" aria-hidden="true"></i>Kemaskini</a></li>
                                        @endcan
                                    </ul>
                                </div>

                                <div class="d-none d-md-inline-flex gap-2">
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" title="Muat turun" aria-label="Pilihan muat turun aset tanah">
                                            <i class="bi bi-download"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end menu-kad">
                                            @include('pdf._pilihan-muat-turun', ['jenis' => 'tanah', 'aset' => $item])
                                        </ul>
                                    </div>

                                    @can('tanah.ubah')
                                        <a
                                            href="{{ route('tanah.edit', $item) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Kemaskini aset tanah"
                                        >
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-5 text-center">
                                <i class="bi bi-map text-secondary fs-2 d-block mb-2"></i>
                                <span class="text-secondary">Tiada aset tanah didaftarkan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-jadual :paginator="$tanah" />
    </div>
    <div
        class="modal fade"
        id="modalButiranAset"
        tabindex="-1"
        aria-labelledby="tajukModalButiranAset"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content border-0 shadow" data-kandungan-modal>
                <div class="modal-body text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="text-secondary mt-3 mb-0">Memuatkan butiran aset...</p>
                </div>
            </div>
        </div>
    </div>
    {{-- Butang tambah terapung (telefon) --}}
    @can('tanah.ubah')
        <a href="{{ route('tanah.create') }}" class="fab-tambah d-md-none" aria-label="Daftar Aset Tanah" title="Daftar Aset Tanah">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
        </a>
    @endcan

    <div class="ruang-fab d-md-none" aria-hidden="true"></div>
@endsection