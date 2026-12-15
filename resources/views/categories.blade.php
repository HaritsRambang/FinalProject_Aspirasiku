@extends('layouts.app')
@section('title','Kategori')
@section('content')
<div class="page-heading">
<div>
<div class="eyebrow">PENGELOLAAN <span>/</span> KATEGORI</div>
<h1>Kategori Laporan<span class="title-dot">.</span>
</h1>
<p>Kelompokkan setiap suara agar sampai ke tempat yang tepat.</p>
</div>
<button class="button primary" data-dialog="category-new">
<x-icon name="plus"/>Tambah Kategori</button>
</div>
<div class="category-grid">@foreach($categories as $cat)<article class="card category-management">
<div class="card-heading">
<span class="category-icon color-{{ $loop->index%5 }}">
<x-icon name="folder"/>
</span>
<span class="badge {{ $cat->is_active?'status-resolved':'status-cancelled' }}">
<i>
</i>{{ $cat->is_active?'Aktif':'Nonaktif' }}</span>
</div>
<h2>{{ $cat->name }}</h2>
<p>{{ $cat->description?:'Belum ada deskripsi.' }}</p>
<div class="category-management-footer">
<span>{{ $cat->complaints_count }} laporan</span>
<button class="button outline compact" data-dialog="category-{{ $cat->id }}">
<x-icon name="edit"/>Edit</button>
</div>
</article>@endforeach</div>
@foreach($categories->prepend(new \App\Models\Category) as $cat)<dialog id="category-{{ $cat->exists?$cat->id:'new' }}">
<div class="dialog-heading">
<h2>{{ $cat->exists?'Edit':'Tambah' }} Kategori</h2>
<button class="icon-button" type="button" data-close-dialog aria-label="Tutup">×</button>
</div>
<form action="{{ $cat->exists?route('admin.categories.update',$cat):route('admin.categories.store') }}" method="post">@csrf @if($cat->exists)@method('PATCH')@endif<label>Nama kategori<input name="name" value="{{ $cat->name }}" required maxlength="100">
</label>
<label>Deskripsi<textarea name="description" maxlength="1000" rows="3">{{ $cat->description }}</textarea>
</label>
<label>Status<select name="is_active">
<option value="1" @selected(!$cat->exists||$cat->is_active)>Aktif</option>
<option value="0" @selected($cat->exists&&!$cat->is_active)>Nonaktif</option>
</select>
</label>
<button class="button primary full-width">Simpan Kategori</button>
</form>@if($cat->exists)<form action="{{ route('admin.categories.delete',$cat) }}" method="post" data-confirm="Hapus kategori ini? Kategori yang terpakai tidak dapat dihapus.">@csrf @method('DELETE')<button class="button danger full-width spaced-top">Hapus Kategori</button>
</form>@endif</dialog>@endforeach
@endsection
