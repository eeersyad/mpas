{{-- Desktop: kad hubungan --}}
<section class="kad-awam portal-hubungi d-none d-md-flex">
    <div class="portal-hubungi-teks">
        <span class="ikon-borang-awam"><i class="bi bi-headset"></i></span>
        <div>
            <h2>Berminat untuk menyewa?</h2>
            <p>Hubungi {{ $hubungan['nama'] }} untuk urusan sewaan.</p>
        </div>
    </div>
    <div class="portal-hubungi-butang">
        @foreach ($hubungan['telefon'] as $talian)
            <a href="tel:{{ $talian['tel'] }}" class="btn btn-tema" title="{{ $talian['label'] }}"><i class="bi bi-telephone-fill me-2"></i>{{ $talian['nombor'] }}</a>
        @endforeach
        <a href="mailto:{{ $hubungan['emel'] }}" class="btn btn-outline-tema" title="{{ $hubungan['emel'] }}"><i class="bi bi-envelope me-2"></i>Emel</a>
    </div>
</section>

{{-- Mobile: bottom sheet hubungan --}}
<div class="offcanvas offcanvas-bottom panel-penapis-mobile" tabindex="-1" id="lembaranHubungi" aria-labelledby="lembaranHubungiTajuk">
    <div class="pemegang-panel" aria-hidden="true"></div>
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title mb-0" id="lembaranHubungiTajuk">Hubungi Kami</h5>
            <small class="text-muted">{{ $hubungan['nama'] }}</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body pb-4">
        @foreach ($hubungan['telefon'] as $talian)
            <a href="tel:{{ $talian['tel'] }}" class="portal-baris-hubungi">
                <span class="portal-baris-ikon"><i class="bi bi-telephone-fill"></i></span>
                <span class="flex-fill"><small>{{ $talian['label'] }}</small><strong>{{ $talian['nombor'] }}</strong></span>
                <i class="bi bi-chevron-right"></i>
            </a>
        @endforeach
        <a href="mailto:{{ $hubungan['emel'] }}" class="portal-baris-hubungi">
            <span class="portal-baris-ikon"><i class="bi bi-envelope-fill"></i></span>
            <span class="flex-fill text-truncate"><small>Emel</small><strong>{{ $hubungan['emel'] }}</strong></span>
            <i class="bi bi-chevron-right"></i>
        </a>
    </div>
</div>
