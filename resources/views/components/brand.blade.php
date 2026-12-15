<a class="brand" href="{{ auth()->check() ? route('dashboard') : route('home') }}" aria-label="Aspirasiku beranda">
<span class="brand-mark">
<svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
<path d="M7 4h18a4 4 0 0 1 4 4v12a4 4 0 0 1-4 4H14l-8 5v-6a4 4 0 0 1-3-4V8a4 4 0 0 1 4-4Z" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
<path d="M9 11h14M9 17h9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
</svg>
</span>Aspirasiku<span class="brand-dot">.</span>
</a>
