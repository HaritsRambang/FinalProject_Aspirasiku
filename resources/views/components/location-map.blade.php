@props(['complaint', 'editable'=>false])
@push('map-assets')
<link rel="stylesheet" href="{{ asset('css/lib/leaflet.css') }}">
<script src="{{ asset('js/leaflet.js') }}" defer></script>
<script src="{{ asset('js/location-map.js') }}" defer></script>
@endpush
<section class="location-picker" data-location-picker data-editable="{{ $editable?'true':'false' }}" data-lat="{{ $editable?old('latitude',$complaint->latitude):$complaint->latitude }}" data-lng="{{ $editable?old('longitude',$complaint->longitude):$complaint->longitude }}">
<h2>{{ $editable?'Titik lokasi laporan *':'Lokasi laporan' }}</h2>
@if($editable)
<p>Klik lokasi kejadian pada peta, geser penanda, atau isi koordinat. Tampilan awal berada di Desa Pacet, bukan lokasi laporan yang sudah dipilih.</p>
<div class="map-actions"><button type="button" class="button outline" data-locate>Gunakan lokasi saya</button><button type="button" class="button outline" data-center>Pilih titik tengah peta</button></div>
@endif
<div class="report-map" data-map role="region" aria-label="Peta lokasi laporan di Desa Pacet"></div>
<p data-map-status role="status">Memuat peta OpenStreetMap...</p>
@if($editable)
<div class="form-row"><label>Latitude *<input name="latitude" type="number" step="any" min="-90" max="90" required value="{{ old('latitude',$complaint->latitude) }}" placeholder="Contoh: -7.6666911"></label><label>Longitude *<input name="longitude" type="number" step="any" min="-180" max="180" required value="{{ old('longitude',$complaint->longitude) }}" placeholder="Contoh: 112.5380782"></label></div>
@else
@if($complaint->latitude !== null && $complaint->longitude !== null)<p>{{ $complaint->latitude }}, {{ $complaint->longitude }}</p><a class="button outline" href="https://www.openstreetmap.org/?mlat={{ $complaint->latitude }}&mlon={{ $complaint->longitude }}#map=17/{{ $complaint->latitude }}/{{ $complaint->longitude }}" target="_blank" rel="noopener noreferrer">Buka lokasi di OpenStreetMap</a>@else<p>Laporan lama ini belum menyertakan koordinat.</p>@endif
@endif
<small>Peta: © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap contributors</a>. Peta memerlukan internet. Koordinat tetap dapat diisi manual.</small>
</section>
