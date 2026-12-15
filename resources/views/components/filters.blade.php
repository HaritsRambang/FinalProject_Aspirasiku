@props(['categories'])
<form method="get" class="filter-bar">
<div class="field-search">
<x-icon name="search"/>
<input name="q" value="{{ request('q') }}" placeholder="Judul atau nomor tiket" aria-label="Cari judul atau tiket">
</div>
<select name="status" aria-label="Filter status">
<option value="">Semua status</option>@foreach(\App\Enums\ComplaintStatus::cases() as $s)<option value="{{ $s->value }}" @selected(request('status')===$s->value)>{{ $s->label() }}</option>@endforeach</select>
<select name="category" aria-label="Filter kategori">
<option value="">Semua kategori</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(request('category')==$cat->id)>{{ $cat->name }}</option>@endforeach</select>
<label class="date-filter">Dari<input type="date" name="from" value="{{ request('from') }}">
</label>
<label class="date-filter">Sampai<input type="date" name="to" value="{{ request('to') }}">
</label>@if(request('period'))<input type="hidden" name="period" value="{{ request('period') }}">@endif<button class="button primary compact">Terapkan</button>
<a href="{{ url()->current() }}" class="reset-link">Reset</a>
</form>
