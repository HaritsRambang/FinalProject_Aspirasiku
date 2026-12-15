@props(['name'=>'grid'])
@php
$paths = [
'grid'=>'<rect x="3" y="3" width="7" height="7" rx="1.5"/>
<rect x="14" y="3" width="7" height="7" rx="1.5"/>
<rect x="3" y="14" width="7" height="7" rx="1.5"/>
<rect x="14" y="14" width="7" height="7" rx="1.5"/>',
'report'=>'<path d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-3M8 3v5h5M8 3l5 5v2M7 13h4M7 17h3M16 5h5m-2.5-2.5v5M15 15l2 2 4-5"/>',
'folder'=>'<path d="M3 7V5a2 2 0 0 1 2-2h4l2 3h8a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/>
<path d="M3 9h18"/>',
'chart'=>'<path d="M4 20V10h4v10M10 20V4h4v16M16 20V7h4v13M2 20h20"/>',
'settings'=>'<path d="M9 3h6l1 3 3 1 2 5-2 5-3 1-1 3H9l-1-3-3-1-2-5 2-5 3-1z"/>
<circle cx="12" cy="12" r="3"/>',
'help'=>'<circle cx="12" cy="12" r="9"/>
<path d="M9 9a3 3 0 0 1 6 0c0 2-3 2-3 4M12 17h.01"/>',
'logout'=>'<path d="M9 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h4M14 8l5 4-5 4M8 12h13"/>',
'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/>
<path d="m16 16 5 5"/>',
'arrow'=>'<path d="M6 18 18 6M6 6h12v12"/>',
'chevron'=>'<path d="m8 10 4 4 4-4"/>',
'plus'=>'<path d="M12 5v14M5 12h14"/>',
'bell'=>'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
'mail'=>'<rect x="3" y="5" width="18" height="14" rx="4"/>
<path d="m4 7 8 6 8-6"/>',
'check'=>'<path d="m5 12 4 4L19 6"/>',
'clock'=>'<circle cx="12" cy="12" r="9"/>
<path d="M12 7v5l3 2"/>',
'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="3"/>
<path d="M7 3v4M17 3v4M3 11h18"/>',
'download'=>'<path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>',
'shield'=>'<path d="m12 2 8 4v6c0 5-8 10-8 10S4 17 4 12V6zM8 12l3 3 5-6"/>',
'pin'=>'<path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0z"/>
<circle cx="12" cy="10" r="2"/>',
'paperclip'=>'<path d="m9 13 6-6a3 3 0 0 1 4 4l-8 8a5 5 0 0 1-7-7l9-9M7 15l8-8"/>',
'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
'close'=>'<path d="m6 6 12 12M6 18 18 6"/>',
'send'=>'<path d="m3 3 18 9-18 9 4-9-4-9zM7 12h14"/>',
'edit'=>'<path d="m15 3 6 6-11 11-7 1 1-7zM12 6l6 6"/>',
'leaf'=>'<path d="M20 3C5 1 1 13 7 18c6 6 15-1 13-15zM5 21 16 9"/>',
'book'=>'<path d="M12 6C8 3 4 3 2 4v15c4-1 7 0 10 2 3-2 6-3 10-2V4c-2-1-6-1-10 2v15"/>',
'wifi'=>'<path d="M2 8a16 16 0 0 1 20 0M5 12a11 11 0 0 1 14 0M8 16a6 6 0 0 1 8 0M12 20h.01"/>',
'building'=>'<path d="M5 21V3h14v18M2 21h20M9 7h1M14 7h1M9 11h1M14 11h1M10 21v-5h4v5"/>',
'users'=>'<circle cx="9" cy="8" r="3"/>
<path d="M3 21v-3a6 6 0 0 1 12 0v3M17 5a3 3 0 0 1 0 6M21 21v-3a6 6 0 0 0-4-5"/>',
];
@endphp
<svg {{ $attributes->class(['icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] ?? $paths['report'] !!}</svg>
