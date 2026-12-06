<div class="modal-header">
    {{-- Bar aplikasi (telefon) --}}
    <div class="bar-apl-butiran d-md-none">
        <button type="button" class="butang-bar-apl" data-bs-dismiss="modal" aria-label="Kembali">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </button>

        <span class="tajuk-bar-apl">Butiran Tanah</span>

        <div class="dropdown">
            <button type="button" class="butang-bar-apl" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Pilihan lain">
                <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end menu-kad">
                @include('pdf._item-muat-turun-apl', ['jenis' => 'tanah', 'aset' => $tanah])
                @can('tanah.ubah')
                    <li><a class="dropdown-item" href="{{ route('tanah.edit', $tanah) }}"><i class="bi bi-pencil-square" aria-hidden="true"></i>Kemaskini</a></li>
                @endcan
            </ul>
        </div>
    </div>

    <div class="d-none d-md-block">
        <p class="teks-kecil mb-1">BUTIRAN ASET TANAH</p>
        <h5 class="modal-title fw-bold">{{ $tanah->asl_ref_no }}</h5>
        <small class="text-secondary">{{ $tanah->asl_lot_no ?: 'Tiada nombor lot' }}</small>
    </div>

    <button
        type="button"
        class="btn-close d-none d-md-block"
        data-bs-dismiss="modal"
        aria-label="Tutup"
    ></button>
</div>

<div class="modal-body p-4">
    {{-- Ringkasan (telefon) --}}
    <div class="hero-butiran-apl d-md-none">
        <h2>Lot {{ $tanah->asl_lot_no ?: '-' }}</h2>
        <p>{{ $tanah->asl_ref_no }}</p>

        @if ($tanah->asl_location)
            <p class="lokasi-hero">{{ $tanah->asl_location }}</p>
        @endif

        <div class="d-flex flex-wrap gap-1">
            @if ($tanah->asl_status_hakmilik)
                <span class="lencana-jadual biru">{{ \App\Support\Paparan::label($tanah->asl_status_hakmilik) }}</span>
            @endif

            @if ($tanah->asl_status_tanah)
                <span class="lencana-jadual {{ $senaraiStatusTanah->get($tanah->asl_status_tanah)?->kelasWarna() ?? 'kelabu' }}" style="{{ $senaraiStatusTanah->get($tanah->asl_status_tanah)?->gayaWarna() }}">{{ $senaraiStatusTanah->get($tanah->asl_status_tanah)?->sts_label ?? \App\Support\Paparan::label($tanah->asl_status_tanah) }}</span>
            @endif
        </div>
    </div>

    <div class="tab-butiran-melekat">
        <div class="tab-butiran" role="tablist" aria-label="Submenu butiran aset tanah">
            @foreach ([
                1 => 'Maklumat Tanah',
                2 => 'Hakmilik',
                3 => 'Lokasi Peta',
                4 => 'Nilai & Cukai',
                5 => 'Dokumen',
            ] as $nombor => $label)
                <button
                    type="button"
                    class="tab-butiran-butang"
                    data-tab-butiran-butang="{{ $nombor }}"
                    role="tab"
                    aria-selected="false"
                >
                    <span>{{ $nombor }}</span>
                    <em class="label-tab">{{ $label }}</em>
                    <em class="label-tab-pendek">{{ [1 => 'Tanah', 2 => 'Hakmilik', 3 => 'Peta', 4 => 'Nilai & Cukai', 5 => 'Dokumen'][$nombor] }}</em>
                </button>
            @endforeach
        </div>
    </div>

    <section class="panel-butiran aktif" data-tab-butiran-panel="1" role="tabpanel">
        <div class="butiran-seksyen">
            <h6>Maklumat Tanah</h6>
            <p>Butiran asas aset tanah yang telah direkodkan.</p>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>No. Rujukan</dt>
                    <dd>{{ $tanah->asl_ref_no ?: '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>No. Lot</dt>
                    <dd>{{ $tanah->asl_lot_no ?: '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>No. Fail</dt>
                    <dd>{{ $tanah->asl_no_file ?: '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>Keluasan Tanah</dt>
                    <dd>
                        {{ $tanah->asl_land_size !== null
                            ? number_format($tanah->asl_land_size, 2) . ' m²'
                            : '-' }}
                    </dd>
                </dl>
            </div>

            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>Mukim</dt>
                    <dd>{{ \App\Support\Paparan::label($tanah->asl_mukim) }}</dd>
                </dl>
            </div>

            <div class="col-12">
                <dl class="butiran-medan">
                    <dt>Lokasi Tanah</dt>
                    <dd>{{ $tanah->asl_location ?: '-' }}</dd>
                </dl>
            </div>

            <div class="col-12">
                <dl class="butiran-medan">
                    <dt>Catatan</dt>
                    <dd style="white-space: pre-line;">{{ $tanah->asl_note ?: '-' }}</dd>
                </dl>
            </div>
        </div>
    </section>

    <section class="panel-butiran" data-tab-butiran-panel="2" role="tabpanel" hidden>
        <div class="butiran-seksyen">
            <h6>Maklumat Hakmilik</h6>
            <p>Butiran status hakmilik, status tanah dan rekod penerimaan tanah.</p>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>Nombor Hakmilik</dt>
                    <dd>{{ $tanah->asl_hakmilik_no ?: '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>Status Hakmilik</dt>
                    <dd>
                        {{ $tanah->asl_status_hakmilik
                            ? \App\Support\Paparan::label($tanah->asl_status_hakmilik)
                            : '-' }}
                    </dd>
                </dl>
            </div>

            <div class="col-12 col-md-4">
                <dl class="butiran-medan">
                    <dt>Status Tanah</dt>
                    <dd>
                        {{ $tanah->asl_status_tanah
                            ? ($senaraiStatusTanah->get($tanah->asl_status_tanah)?->sts_label ?? \App\Support\Paparan::label($tanah->asl_status_tanah))
                            : '-' }}
                    </dd>
                </dl>
            </div>

            <div class="col-12 col-md-4">
                <dl class="butiran-medan">
                    <dt>Tarikh Terima Hakmilik</dt>
                    <dd>{{ $tanah->asl_tarikh_terima_hakmilik?->format('d/m/Y') ?? '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-4">
                <dl class="butiran-medan">
                    <dt>Tarikh Serah Balik Hakmilik</dt>
                    <dd>{{ $tanah->asl_tarikh_serah_balik_hakmilik?->format('d/m/Y') ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </section>

    <section class="panel-butiran" data-tab-butiran-panel="3" role="tabpanel" hidden>
        <div class="butiran-seksyen">
            <h6>Lokasi Peta</h6>
            <p>Pautan Google Maps dan koordinat kedudukan tanah.</p>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <dl class="butiran-medan">
                    <dt>Pautan Google Maps</dt>
                    <dd>
                        @if ($tanah->asl_gmaps_location)
                            <a href="{{ $tanah->asl_gmaps_location }}" target="_blank" rel="noopener">
                                <i class="bi bi-geo-alt-fill me-1"></i>Buka lokasi Google Maps
                            </a>
                        @else
                            -
                        @endif
                    </dd>
                </dl>
            </div>

            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>Latitud</dt>
                    <dd>{{ $tanah->asl_latitude ?? '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-6">
                <dl class="butiran-medan">
                    <dt>Longitud</dt>
                    <dd>{{ $tanah->asl_longitude ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </section>

    <section class="panel-butiran" data-tab-butiran-panel="4" role="tabpanel" hidden>
        <div class="butiran-seksyen">
            <h6>Nilai & Cukai</h6>
            <p>Nilai kewangan serta status cukai tanah semasa.</p>
        </div>

        <div class="row g-3">
            <div class="col-12 col-md-4">
                <dl class="butiran-medan">
                    <dt>Harga Tanah</dt>
                    <dd>RM {{ $tanah->asl_land_price !== null ? number_format($tanah->asl_land_price, 2) : '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-4">
                <dl class="butiran-medan">
                    <dt>SKP</dt>
                    <dd>RM {{ $tanah->asl_land_skp !== null ? number_format($tanah->asl_land_skp, 2) : '-' }}</dd>
                </dl>
            </div>

            <div class="col-12 col-md-4">
                <dl class="butiran-medan">
                    <dt>Cukai Tanah</dt>
                    <dd>RM {{ $tanah->asl_cukaiT !== null ? number_format($tanah->asl_cukaiT, 2) : '-' }}</dd>
                </dl>
            </div>

            <div class="col-12">
                <dl class="butiran-medan">
                    <dt>Status Cukai Tanah</dt>
                    <dd>
                        @if ($tanah->asl_status_cukaiT)
                            <span class="badge rounded-pill {{ $tanah->asl_status_cukaiT === 'TELAH_DIBAYAR' ? 'text-bg-success' : 'text-bg-danger' }}">
                                {{ \App\Support\Paparan::label($tanah->asl_status_cukaiT) }}
                            </span>
                        @else
                            -
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </section>

    <section class="panel-butiran" data-tab-butiran-panel="5" role="tabpanel" hidden>
        <div class="butiran-seksyen">
            <h6>Dokumen Aset Tanah</h6>
            <p>{{ $tanah->dokumen->count() }} daripada maksimum 4 dokumen direkodkan.</p>
        </div>

        @forelse ($tanah->dokumen as $dokumen)
            <div class="butiran-medan mb-3">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                    <div class="ikon-dokumen">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <div class="flex-grow-1 min-w-0">
                        <span class="lencana-dokumen">
                            {{ \App\Support\Paparan::label($dokumen->asldoc_type) }}
                        </span>

                        <strong class="d-block text-truncate mt-2">
                            {{ $dokumen->asldoc_name }}
                        </strong>

                        <small class="text-secondary">
                            Dimuat naik:
                            {{ $dokumen->uploaded_at?->format('d/m/Y, h:i A') ?? '-' }}
                        </small>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('tanah.dokumen.lihat', [$tanah, $dokumen]) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary butang-lihat-dokumen">
                            <i class="bi bi-eye me-1"></i>Lihat
                        </a>

                        <a
                            href="{{ route('tanah.dokumen.lihat', [$tanah, $dokumen]) }}"
                            download="{{ $dokumen->asldoc_name }}"
                            class="btn btn-sm btn-outline-secondary"
                            title="Muat turun dokumen"
                        >
                            <i class="bi bi-download"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-4 text-secondary">
                <i class="bi bi-folder2-open fs-3 d-block mb-2"></i>
                Tiada dokumen direkodkan untuk aset tanah ini.
            </div>
        @endforelse
    </section>
</div>

<div class="modal-footer">
    {{-- Telefon: bottom sheet --}}
    <button type="button" class="btn btn-outline-secondary butang-pdf-apl d-md-none" data-lembaran-muat-turun data-pdf="{{ route('tanah.pdf', $tanah) }}" data-zip="{{ route('tanah.zip', $tanah) }}">
        <i class="bi bi-download me-1"></i>Muat Turun
    </button>

    {{-- Desktop: menu --}}
    <div class="dropup d-none d-md-block">
        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-download me-1"></i>Muat Turun
        </button>

        <ul class="dropdown-menu dropdown-menu-end menu-kad">
            @include('pdf._pilihan-muat-turun', ['jenis' => 'tanah', 'aset' => $tanah])
        </ul>
    </div>

    @can('tanah.ubah')
        <a href="{{ route('tanah.edit', $tanah) }}" class="btn btn-primary butang-kemaskini-apl">
            <i class="bi bi-pencil-square me-1"></i>Kemaskini
        </a>
    @endcan
</div>