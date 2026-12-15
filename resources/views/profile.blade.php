@extends('layouts.app')
@section('title','Pengaturan Profil')
@section('content')
<div class="page-heading">
<div>
<div class="eyebrow">AKUN <span>/</span> PENGATURAN</div>
<h1>Profil Anda<span class="title-dot">.</span>
</h1>
<p>Jaga informasi akun Anda tetap mutakhir.</p>
</div>
</div>
<section class="card form-card narrow-card">
<div class="profile-summary">
<span class="avatar avatar-self large-avatar">{{ mb_substr(auth()->user()->name,0,1) }}</span>
<div>
<h2>{{ auth()->user()->name }}</h2>
<p class="muted">{{ auth()->user()->role==='admin'?'Administrator':'Pelapor' }}</p>
</div>
</div>
<form action="{{ route('profile.save') }}" method="post">@csrf @method('PATCH')<label>Nama lengkap<input name="name" value="{{ old('name',auth()->user()->name) }}" required maxlength="100">
</label>
<label>Email<input type="email" name="email" value="{{ old('email',auth()->user()->email) }}" required maxlength="255">
</label>
<button class="button primary">Simpan Perubahan</button>
</form>
</section>
@endsection
