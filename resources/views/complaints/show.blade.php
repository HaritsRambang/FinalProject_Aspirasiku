@extends('layouts.app')
@section('title','Detail Laporan')
@section('content')
<div class="page-heading">
<div>
<div class="eyebrow">LAPORAN <span>/</span> DETAIL</div>
<h1>Ruang Tindak Lanjut<span class="title-dot">.</span>
</h1>
<p>Pantau setiap langkah dari suara yang Anda sampaikan.</p>
</div>
<a class="button outline" href="{{ route('complaints.index') }}">← Semua Laporan</a>
</div>
<div class="detail-grid">
<div class="detail-main">
<article class="card detail-card">
<div class="detail-meta">
<span>{{ $complaint->type==='aspiration'?'ASPIRASI':'PENGADUAN' }} · {{ $complaint->category->name }}</span>
<x-badge :status="$complaint->status"/>
</div>
<h2>{{ $complaint->title }}</h2>
<code class="ticket-full">{{ $complaint->ticket_number }}</code>
<div class="report-author">
<span class="avatar pastel-0">{{ mb_substr($complaint->user->name,0,1) }}</span>
<div>
<strong>{{ $complaint->user->name }}</strong>
<small>{{ $complaint->created_at->format('d M Y, H:i') }} WIB</small>
</div>
</div>
<p class="report-body">{{ $complaint->description }}</p>
<div class="location-meta">
<span>
<x-icon name="pin"/>{{ $complaint->location?:'Lokasi tidak dicantumkan' }}</span>
<span>
<x-icon name="calendar"/>{{ $complaint->incident_date?->format('d M Y')?:'Tanggal kejadian tidak dicantumkan' }}</span>
</div>
<div class="attachment-section">
<x-location-map :complaint="$complaint"/>
<h3>Bukti Pendukung <span>{{ $complaint->attachments->count() }}</span>
</h3>@forelse($complaint->attachments as $file)
@if(in_array($file->mime_type,['image/jpeg','image/png']))
<figure class="evidence-photo" data-evidence-photo>
<p role="status" data-photo-status>Memuat foto...</p>
<a href="{{ route('attachments.show',['attachment'=>$file,'preview'=>1]) }}" target="_blank" rel="noopener" aria-label="Buka ukuran penuh: {{ $file->original_name }}">
<img src="{{ route('attachments.show',['attachment'=>$file,'preview'=>1]) }}" alt="Bukti laporan: {{ $file->original_name }}" width="1000" height="660" loading="lazy" data-evidence-image>
</a>
<figcaption>{{ $file->original_name }}. Pilih foto untuk membuka ukuran penuh.</figcaption>
</figure>
@endif
<a href="{{ route('attachments.show',$file) }}" class="attachment-link">
<x-icon name="paperclip"/>
<span>{{ $file->original_name }}<small>{{ number_format($file->file_size/1024,1) }} KB · Unduh file</small>
</span>
<x-icon name="download"/>
</a>@empty<p class="muted">Tidak ada lampiran pada laporan ini.</p>@endforelse</div>@if(auth()->user()->role==='user' && $complaint->status===\App\Enums\ComplaintStatus::Submitted)<div class="detail-actions">
<a class="button outline" href="{{ route('complaints.edit',$complaint) }}">
<x-icon name="edit"/>Edit Laporan</a>
<form method="post" action="{{ route('complaints.cancel',$complaint) }}" data-confirm="Batalkan laporan ini? Riwayat akan tetap tersimpan.">@csrf @method('PATCH')<button class="button danger">Batalkan Laporan</button>
</form>
</div>@endif</article>
<section class="card detail-card">
<div class="card-heading">
<h2>Tanggapan Pengelola</h2>
<span class="count-chip">{{ $complaint->responses->count() }}</span>
</div>@forelse($complaint->responses as $response)<article class="response-item">
<span class="avatar avatar-admin">
<x-icon name="shield"/>
</span>
<div>
<strong>{{ $response->admin->name }} <span class="admin-label">ADMIN</span>
</strong>
<small>{{ $response->created_at->format('d M Y, H:i') }} WIB</small>
<p>{{ $response->message }}</p>
</div>
</article>@empty<div class="quiet-empty">
<x-icon name="mail"/>
<p>Belum ada tanggapan. Pembaruan dari pengelola akan tampil di sini.</p>
</div>@endforelse @if(auth()->user()->role==='admin')<form action="{{ route('admin.complaints.responses',$complaint) }}" method="post" class="response-form">@csrf<label for="message">Tulis tanggapan</label>
<textarea id="message" name="message" required maxlength="5000" rows="3" placeholder="Sampaikan perkembangan penanganan...">{{ old('message') }}</textarea>
<button class="button primary">
<x-icon name="send"/>Kirim Tanggapan</button>
</form>@endif</section>
</div>
<aside class="detail-side">
@if($complaint->follow_up_assignee || in_array($complaint->status, [\App\Enums\ComplaintStatus::Processing, \App\Enums\ComplaintStatus::Resolved], true))
<section class="card detail-card follow-up-card">
    <h2>Rencana Tindak Lanjut</h2>
    @if($complaint->follow_up_assignee)
        <dl>
            <dt>Penanggung jawab</dt>
            <dd>{{ $complaint->follow_up_assignee }}</dd>
            <dt>Target penyelesaian</dt>
            <dd><time datetime="{{ $complaint->follow_up_due_on->format('Y-m-d') }}">{{ $complaint->follow_up_due_on->translatedFormat('j F Y') }}</time></dd>
            <dt>Rencana tindakan</dt>
            <dd class="follow-up-action">{{ $complaint->follow_up_action }}</dd>
        </dl>
    @else
        <p>Rencana tindak lanjut belum tercatat.</p>
    @endif
    @if(auth()->user()->role === 'admin' && $complaint->status === \App\Enums\ComplaintStatus::Processing)
        <details @if($errors->hasAny(['follow_up_assignee','follow_up_action','follow_up_due_on'])) open @endif>
            <summary>{{ $complaint->follow_up_assignee ? 'Ubah rencana' : 'Isi rencana' }}</summary>
            <form action="{{ route('admin.complaints.follow-up', $complaint) }}" method="post">
                @csrf
                @method('PATCH')
                @include('complaints.follow-up-fields')
                <button class="button outline full-width">Simpan Rencana</button>
            </form>
        </details>
    @endif
</section>
@endif
@if(auth()->user()->role==='admin' && count($complaint->status->next()))<section class="card detail-card">
<h2>Tindak Lanjut</h2>
<p class="card-description">Ubah status sesuai progres penanganan.</p>
<form action="{{ route('admin.complaints.status',$complaint) }}" method="post">@csrf @method('PATCH')<label>Status selanjutnya<select name="status" required>@foreach($complaint->status->next() as $s)@if($s!==\App\Enums\ComplaintStatus::Cancelled)<option value="{{ $s->value }}">{{ $s->label() }}</option>@endif @endforeach</select>
</label>
<label>Catatan / tanggapan akhir<textarea name="notes" rows="3" maxlength="5000" placeholder="Wajib untuk penolakan dan penyelesaian">{{ old('notes') }}</textarea>
</label>
@if($complaint->status === \App\Enums\ComplaintStatus::Verified)
    <p class="card-description">Isi rencana agar pelapor mengetahui siapa yang menangani laporan dan kapan tindakan ditargetkan selesai.</p>
    @include('complaints.follow-up-fields')
@endif
<button class="button primary full-width">Perbarui Status <span>↗</span>
</button>
</form>
</section>@endif<section class="card detail-card">
<h2>Perjalanan Laporan</h2>
<p class="card-description">Transparan di setiap langkah.</p>
<ol class="timeline">@foreach($complaint->histories as $history)<li>
<span class="timeline-point">
<x-icon name="check"/>
</span>
<div>
<strong>{{ \App\Enums\ComplaintStatus::from($history->new_status)->label() }}</strong>
<small>{{ $history->created_at->format('d M Y, H:i') }} WIB</small>
<p>{{ $history->notes }}</p>
<span class="muted">{{ $history->actor->name }}</span>
</div>
</li>@endforeach</ol>
</section>
</aside>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/evidence-gallery.js') }}" defer></script>
@endpush
