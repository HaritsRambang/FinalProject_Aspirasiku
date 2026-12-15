@props(['status'])
@php $s=$status instanceof \App\Enums\ComplaintStatus ? $status : \App\Enums\ComplaintStatus::from($status); @endphp
<span class="badge status-{{ $s->value }}">
<i>
</i>{{ $s->label() }}</span>
