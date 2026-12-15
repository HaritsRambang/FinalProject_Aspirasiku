@props(['complaints'])
<div class="table-scroll">
<table>
<thead>
<tr>
<th>Laporan</th>
<th>Kategori</th>@if(auth()->user()->role==='admin')<th>Pelapor</th>@endif<th>Status</th>
<th>Tanggal</th>
<th>
<span class="sr-only">Aksi</span>
</th>
</tr>
</thead>
<tbody>@forelse($complaints as $c)<tr>
<td>
<a class="table-title" href="{{ route('complaints.show',$c) }}">{{ $c->title }}</a>
<small class="ticket">{{ $c->ticket_number }}</small>
</td>
<td>{{ $c->category->name }}</td>@if(auth()->user()->role==='admin')<td>{{ $c->user->name }}</td>@endif<td>
<x-badge :status="$c->status"/>
</td>
<td class="no-wrap">{{ $c->created_at->format('d M Y') }}</td>
<td>
<a class="icon-button small" href="{{ route('complaints.show',$c) }}" aria-label="Detail {{ $c->title }}">
<x-icon name="arrow"/>
</a>
</td>
</tr>@empty<tr>
<td colspan="6">
<div class="empty-state">
<x-icon name="search"/>
<h3>Belum ada laporan yang sesuai</h3>
<p>Coba ubah filter atau kata pencarian Anda.</p>
</div>
</td>
</tr>@endforelse</tbody>
</table>
</div>
<div class="pagination-footer">
<span>Menampilkan {{ $complaints->firstItem()??0 }}–{{ $complaints->lastItem()??0 }} dari {{ $complaints->total() }} laporan</span>
<div class="pager">@if($complaints->onFirstPage())<span>Sebelumnya</span>@else<a href="{{ $complaints->previousPageUrl() }}">← Sebelumnya</a>@endif<strong>{{ $complaints->currentPage() }} / {{ $complaints->lastPage() }}</strong>@if($complaints->hasMorePages())<a href="{{ $complaints->nextPageUrl() }}">Selanjutnya →</a>@else<span>Selanjutnya</span>@endif</div>
</div>
