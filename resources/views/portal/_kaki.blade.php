@php
    $hubunganKaki = config('portal.hubungan');
@endphp

{{-- Footer portal awam (desktop) --}}
<footer class="portal-kaki d-none d-md-block">
    <div class="portal-kaki-dalam">
        <div class="portal-kaki-jenama">
            <img src="{{ asset('images/logo-mdm-2.png') }}" alt="Majlis Daerah Marang">
            <div>
                <strong>Majlis Daerah Marang</strong>
                <small>Portal Aset Awam &middot; MPAS</small>
            </div>
        </div>

        <div class="portal-kaki-hubungi">
            @foreach ($hubunganKaki['telefon'] as $talian)
                <a href="tel:{{ $talian['tel'] }}"><i class="bi bi-telephone"></i>{{ $talian['nombor'] }}</a>
            @endforeach
            <a href="mailto:{{ $hubunganKaki['emel'] }}"><i class="bi bi-envelope"></i>{{ $hubunganKaki['emel'] }}</a>
        </div>
    </div>

    <div class="portal-kaki-bawah">&copy; 2025 Majlis Daerah Marang. Hak cipta terpelihara.</div>
</footer>
