document.querySelectorAll('[data-evidence-image]').forEach(image => {
    const status = image.closest('[data-evidence-photo]').querySelector('[data-photo-status]');
    const update = () => {
        const ok = image.naturalWidth > 0;
        status.hidden = ok;
        status.textContent = ok ? '' : 'Foto tidak dapat dimuat. Muat ulang halaman atau gunakan tautan unduh di bawah.';
    };
    image.addEventListener('load',update);
    image.addEventListener('error',update);
    if(image.complete) update();
});
