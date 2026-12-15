@extends('layouts.app')
@section('title',$complaint->exists?'Edit Laporan':'Buat Laporan')
@section('content')
<div class="page-heading">
<div>
<div class="eyebrow">LAPORAN <span>/</span> {{ $complaint->exists?'EDIT':'BARU' }}</div>
<h1>{{ $complaint->exists?'Edit Laporan':'Sampaikan Suara' }}<span class="title-dot">.</span>
</h1>
<p>Ceritakan dengan jelas, agar kami dapat membantu lebih tepat.</p>
</div>
<a class="button outline" href="{{ route('complaints.index') }}">← Kembali</a>
</div>
<div class="form-layout">
<section class="card form-card">
<form action="{{ $complaint->exists?route('complaints.update',$complaint):route('complaints.store') }}" method="post" enctype="multipart/form-data">@csrf @if($complaint->exists)@method('PATCH')@endif<h2>Detail Laporan</h2>
<p class="card-description">Kolom bertanda * wajib diisi.</p>
<div class="form-row">
<label>Jenis laporan *<select name="type" required>
<option value="complaint" @selected(old('type',$complaint->type)==='complaint')>Pengaduan</option>
<option value="aspiration" @selected(old('type',$complaint->type)==='aspiration')>Aspirasi / usulan</option>
</select>@error('type')<small class="field-error">{{ $message }}</small>@enderror</label>
<label>Kategori *<select name="category_id" required>
<option value="">Pilih kategori</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id',$complaint->category_id)===$cat->id || old('category_id',$complaint->category_id)==(string)$cat->id)>{{ $cat->name }}</option>@endforeach</select>@error('category_id')<small class="field-error">{{ $message }}</small>@enderror</label>
</div>
<label>Judul laporan *<input name="title" value="{{ old('title',$complaint->title) }}" required minlength="5" maxlength="150" placeholder="Contoh: Saluran air tersumbat di lingkungan desa">@error('title')<small class="field-error">{{ $message }}</small>@enderror</label>
<label>Deskripsi *<textarea name="description" rows="6" required minlength="20" maxlength="5000" placeholder="Jelaskan kondisi, dampak, serta harapan tindak lanjut Anda...">{{ old('description',$complaint->description) }}</textarea>
<small>Minimal 20 karakter. Hindari data pribadi yang tidak diperlukan.</small>@error('description')<small class="field-error">{{ $message }}</small>@enderror</label>
<div class="form-row">
<label>Keterangan lokasi<input name="location" value="{{ old('location',$complaint->location) }}" maxlength="255" placeholder="Nama jalan, RT/RW, atau patokan di Desa Pacet">
</label>
<label>Tanggal kejadian<input type="date" name="incident_date" value="{{ old('incident_date',$complaint->incident_date?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}">
</label>
</div>
<x-location-map :complaint="$complaint" :editable="true"/>
<label>Gambar bukti *<div class="upload-zone">
<x-icon name="paperclip"/>
<strong>Tambahkan bukti pendukung</strong>
<span>Wajib minimal satu gambar JPG atau PNG. Maksimal 3 gambar, masing-masing 5 MB.</span>
<input type="file" name="attachments[]" multiple accept="image/jpeg,image/png" data-files @required(!$complaint->exists || !$complaint->attachments()->whereIn('mime_type',['image/jpeg','image/png'])->exists())>
<small data-file-label>Belum ada file dipilih</small>
</div>@if($complaint->exists)<small>{{ $complaint->attachments()->count() }} lampiran sudah tersimpan. Lampiran baru ditambahkan ke laporan.</small>@endif @error('attachments')<small class="field-error">{{ $message }}</small>@enderror</label>
<div class="form-end">
<span>
<x-icon name="shield"/>Laporan dan bukti Anda bersifat privat.</span>
<button class="button primary">
<x-icon name="send"/>{{ $complaint->exists?'Simpan Perubahan':'Kirim Laporan' }}</button>
</div>
</form>
</section>
<aside class="form-aside">
<div class="card">
<span class="soft-icon">
<x-icon name="leaf"/>
</span>
<h3>Suara yang jelas,<br>dampak yang nyata.</h3>
<p>Pilih kategori yang paling sesuai agar laporan lebih mudah ditindaklanjuti.</p>
<ol>
<li>Gunakan judul yang spesifik.</li>
<li>Ceritakan kronologi dan lokasi.</li>
<li>Unggah gambar bukti kondisi yang dilaporkan.</li>
<li>Tentukan titik koordinat lokasi kejadian.</li>
<li>Pantau tanggapan di detail laporan.</li>
</ol>
</div>
<div class="privacy-note">
<x-icon name="shield"/>
<p>Hanya Anda dan administrator yang dapat mengakses laporan ini.</p>
</div>
</aside>
</div>
@endsection
