document.querySelectorAll('[data-location-picker]').forEach(root => {
    const status = root.querySelector('[data-map-status]');
    const editable = root.dataset.editable === 'true';
    const latInput = root.querySelector('[name=latitude]');
    const lngInput = root.querySelector('[name=longitude]');
    const valid = (lat,lng) => lat !== '' && lng !== '' && Number.isFinite(Number(lat)) && Number.isFinite(Number(lng)) && Math.abs(Number(lat)) <= 90 && Math.abs(Number(lng)) <= 180;
    if (!window.L) { status.textContent = 'Peta tidak dapat dimuat. Periksa koneksi internet atau isi koordinat manual.'; root.querySelectorAll('button').forEach(b=>b.disabled=true); return; }
    const hasPoint = valid(root.dataset.lat,root.dataset.lng);
    const map = L.map(root.querySelector('[data-map]'),{scrollWheelZoom:false,zoomAnimation:false,fadeAnimation:false}).setView(hasPoint?[Number(root.dataset.lat),Number(root.dataset.lng)]:[-7.6666911,112.5380782],16);
    let marker;
    const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19,attribution:'&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'}).addTo(map);
    tiles.on('tileerror',()=>{status.textContent='Sebagian peta gagal dimuat. Periksa koneksi; koordinat dapat diisi manual.';});
    function point(lat,lng) {
        if(!valid(lat,lng)) return;
        const coords=[Number(lat),Number(lng)];
        if(marker) marker.setLatLng(coords);
        else {
            marker=L.marker(coords,{draggable:editable,alt:'Titik lokasi laporan',icon:L.divIcon({className:'report-pin',html:'<span aria-hidden="true"></span>',iconSize:[28,36],iconAnchor:[14,36]})}).addTo(map);
            if(editable) marker.on('dragend',()=>{const p=marker.getLatLng();point(p.lat,p.lng);});
        }
        if(editable) {latInput.value=coords[0].toFixed(7);lngInput.value=coords[1].toFixed(7);}
        status.textContent='Titik dipilih: '+coords[0].toFixed(7)+', '+coords[1].toFixed(7)+'. Pastikan sesuai lokasi kejadian.';
    }
    status.textContent=hasPoint?'Lokasi tersimpan.':'Belum ada titik laporan yang dipilih.';
    if(hasPoint) point(root.dataset.lat,root.dataset.lng);
    if(!editable) return;
    map.on('click',e=>point(e.latlng.lat,e.latlng.lng));
    [latInput,lngInput].forEach(input=>input.addEventListener('change',()=>{if(valid(latInput.value,lngInput.value)){point(latInput.value,lngInput.value);map.panTo(marker.getLatLng());}else{if(marker){map.removeLayer(marker);marker=null;}status.textContent='Isi kedua koordinat dengan angka dalam rentang yang valid.';}}));
    root.querySelector('[data-center]').addEventListener('click',()=>{const p=map.getCenter();point(p.lat,p.lng);});
    root.querySelector('[data-locate]').addEventListener('click',event=>{
        const button=event.currentTarget;
        if(!navigator.geolocation){status.textContent='Perangkat tidak mendukung lokasi. Pilih titik pada peta.';return;}
        button.disabled=true;status.textContent='Mencari lokasi perangkat...';
        navigator.geolocation.getCurrentPosition(result=>{button.disabled=false;point(result.coords.latitude,result.coords.longitude);map.setView(marker.getLatLng(),17);status.textContent+=' Akurasi perangkat sekitar '+Math.round(result.coords.accuracy)+' meter.';},()=>{button.disabled=false;status.textContent='Lokasi perangkat tidak tersedia atau izin ditolak. Pilih titik pada peta atau isi koordinat.';},{enableHighAccuracy:true,timeout:12000,maximumAge:0});
    });
});
