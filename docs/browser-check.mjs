import { spawn, spawnSync } from 'node:child_process';
import { mkdtemp, readFile, writeFile, mkdir, rm } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join, resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
const root=resolve(dirname(fileURLToPath(import.meta.url)),'..');
const base=process.env.APP_TEST_URL||'http://127.0.0.1:8088';
const profile=await mkdtemp(join(tmpdir(),'aspirasiku-browser-'));
const chrome=spawn(process.env.CHROME_PATH||'C:/Program Files/Google/Chrome/Application/chrome.exe',
    ['--headless=new','--remote-debugging-port=0','--no-first-run',`--user-data-dir=${profile}`,'about:blank'],{windowsHide:true,stdio:'ignore'});
const pause=ms=>new Promise(r=>setTimeout(r,ms));
let socket,id=0;const pending=new Map();const checks=[];const browserErrors=[];
function call(method,params={}){return new Promise((resolve,reject)=>{const key=++id;const timer=setTimeout(()=>{pending.delete(key);reject(new Error(method))},20000);pending.set(key,{resolve,reject,timer});socket.send(JSON.stringify({id:key,method,params}))})}
async function evaluate(expression){const r=await call('Runtime.evaluate',{expression,awaitPromise:true,returnByValue:true});if(r.exceptionDetails)throw new Error(r.exceptionDetails.text+' '+JSON.stringify(r.exceptionDetails.exception));return r.result.value}
async function until(expression){for(let n=0;n<150;n++){if(await evaluate(expression))return;await pause(100)}throw new Error('Timeout: '+expression)}
async function go(path,expected){await call('Page.navigate',{url:base+path});await until(`document.readyState==='complete' && document.body.innerText.includes(${JSON.stringify(expected)})`)}
async function set(selector,value){await evaluate(`document.querySelector(${JSON.stringify(selector)}).value=${JSON.stringify(value)}`)}
async function click(selector){await evaluate(`document.querySelector(${JSON.stringify(selector)}).click()`)}
async function upload(selector,file){
    const {root}=await call('DOM.getDocument',{depth:-1});
    const {nodeId}=await call('DOM.querySelector',{nodeId:root.nodeId,selector});
    if(!nodeId)throw new Error('File input not found: '+selector);
    await call('DOM.setFileInputFiles',{nodeId,files:[file]});
}
async function shot(name,width=1440,height=1000){await call('Emulation.setDeviceMetricsOverride',{width,height,deviceScaleFactor:1,mobile:width<600});await evaluate('document.fonts.ready');await pause(250);const {data}=await call('Page.captureScreenshot',{format:'png',captureBeyondViewport:true});await writeFile(join(root,'docs','screenshots',name+'.png'),Buffer.from(data,'base64'));const overflow=await evaluate('document.documentElement.scrollWidth>innerWidth');if(overflow)throw new Error('Horizontal page overflow: '+name);checks.push({name,width,overflow:false})}
async function login(role){await go('/login','Senang bertemu');await click(`[data-demo="${role}"]`);await click('.auth-submit');await until(`location.pathname==='/dashboard'&&document.body.innerText.includes('Dashboard')`)}
async function logout(){await click('form[action$="/logout"] button');await until(`location.pathname==='/login'`)}
try{
    let port;for(let n=0;n<100;n++){try{port=(await readFile(join(profile,'DevToolsActivePort'),'utf8')).split('\n')[0];break}catch{await pause(100)}}
    if(!port)throw new Error('Chrome not ready');
    const target=await(await fetch(`http://127.0.0.1:${port}/json/new?about:blank`,{method:'PUT'})).json();
    socket=new WebSocket(target.webSocketDebuggerUrl);await new Promise(r=>socket.addEventListener('open',r,{once:true}));
    socket.addEventListener('message',event=>{const msg=JSON.parse(event.data),p=pending.get(msg.id);if(p){clearTimeout(p.timer);pending.delete(msg.id);msg.error?p.reject(msg.error):p.resolve(msg.result)}if(msg.method==='Runtime.exceptionThrown')browserErrors.push(msg.params.exceptionDetails.text)});
    await call('Page.enable');await call('Runtime.enable');await call('DOM.enable');await mkdir(join(root,'docs','screenshots'),{recursive:true});
    const evidenceFixture=join(profile,'evidence.png');
    const fixture=spawnSync(process.env.PHP_CLI_PATH||'php',['-r',
        '$im=imagecreatetruecolor(960,600);$bg=imagecolorallocate($im,232,240,232);$green=imagecolorallocate($im,23,91,64);$road=imagecolorallocate($im,88,96,88);$hole=imagecolorallocate($im,45,48,42);imagefill($im,0,0,$bg);imagefilledrectangle($im,0,0,959,90,$green);imagefilledrectangle($im,0,250,959,470,$road);imagefilledellipse($im,300,330,160,65,$hole);imagefilledellipse($im,600,390,210,75,$hole);imagestring($im,5,28,30,"SIMULASI BUKTI - BUKAN KEJADIAN NYATA",$bg);imagestring($im,5,28,120,"ASPIRASIKU | DESA PACET",$green);imagestring($im,4,28,520,"Gambar sintetis untuk dokumentasi alur upload dan preview.",$green);imagepng($im,$argv[1]);imagedestroy($im);',
        evidenceFixture],{encoding:'utf8',windowsHide:true});
    if(fixture.status!==0)throw new Error('Could not generate synthetic evidence preview: '+fixture.stderr);
    if (!process.argv.includes('--follow-up')) {
        await go('/','Desa Pacet');await shot('01-landing');
        if(!process.argv.includes('--pacet')&&!process.argv.includes('--photos')&&!process.argv.includes('--visual-only')){
            await go('/login','Senang bertemu Anda');await shot('16-login');
            await go('/register','Mulai bawa perubahan.');await shot('17-register');
        }
    }
    if (process.argv.includes('--follow-up')) {
        const path = process.env.APP_FOLLOW_UP_TEST_PATH;
        if (!process.env.APP_TEST_URL || !path) throw new Error('Use an isolated server and specify APP_FOLLOW_UP_TEST_PATH.');
        const statusForm = 'form[action$="/status"]';
        const planForm = 'form[action$="/follow-up"]';
        const fillPlan = async (form, assignee) => {
            await set(form+' [name=follow_up_assignee]', assignee);
            await set(form+' [name=follow_up_action]', 'Periksa kondisi di lokasi dan jadwalkan perbaikan.');
            const today = await evaluate(`document.querySelector('${form} [name=follow_up_due_on]').min`);
            await set(form+' [name=follow_up_due_on]', today);
        };
        await login('admin');
        await go(path, 'Tindak Lanjut');
        if (await evaluate(`document.querySelector('${statusForm}').checkValidity()`)) throw new Error('Empty follow-up form accepted.');
        await fillPlan(statusForm, 'Tim fasilitas desa');
        await click(statusForm+' button');
        await until("document.querySelector('.follow-up-card dd')?.textContent.includes('Tim fasilitas desa')");
        await click('.follow-up-card summary');
        await fillPlan(planForm, 'Petugas fasilitas desa');
        await click(planForm+' button');
        await until("document.querySelector('.follow-up-card dd')?.textContent.includes('Petugas fasilitas desa')");
        await shot('rencana-admin');
        await logout();
        await login('pelapor');
        await go(path, 'Petugas fasilitas desa');
        if (await evaluate("!!document.querySelector('.follow-up-card form')")) throw new Error('Reporter sees edit controls.');
        await shot('rencana-pelapor-mobile',360,900);
        if (browserErrors.length) throw new Error(JSON.stringify(browserErrors));
        console.log(JSON.stringify({checks,browserErrors,flows:['required fields','save with status transition','update plan','reporter read-only']}));
    } else if(process.argv.includes('--photos')) {
        for(const role of ['pelapor','admin']) {
            await login(role);await go('/complaints','Laporan');
            const detail=await evaluate("document.querySelector('.table-title').getAttribute('href')");
            await go(new URL(detail).pathname,'Bukti Pendukung');
            await evaluate("document.querySelector('[data-evidence-photo]').scrollIntoView()");
            await until("document.querySelector('[data-evidence-image]')?.naturalWidth>0");
            await shot('foto-'+role,role==='admin'?1440:360,1000);
            const url=await evaluate("document.querySelector('[data-evidence-photo] a').href");
            await call('Page.navigate',{url});await until("document.querySelector('img')?.naturalWidth>0");
            await go('/dashboard','Dashboard');await logout();
        }
        await writeFile(join(root,'docs','photo-browser-results.json'),JSON.stringify({checks,browserErrors,flows:['pelapor inline photo loaded','admin inline photo loaded','full size image opened for both roles','logout']},null,2));
        console.log(JSON.stringify({checks:'passed',browserErrors}));
    } else if(process.argv.includes('--pacet')) {
        await login('pelapor');await go('/complaints/create','Titik lokasi laporan');
        await until("!!window.L && !!document.querySelector('.leaflet-container')");
        if(await evaluate("document.querySelector('[name=latitude]').value!==''"))throw new Error('Initial coordinate was silently selected');
        await click('[data-center]');
        if(!await evaluate("!!document.querySelector('[name=latitude]').value && !!document.querySelector('.report-pin')"))throw new Error('Center selection failed');
        await set('[name=latitude]','-7.667');await evaluate("document.querySelector('[name=latitude]').dispatchEvent(new Event('change',{bubbles:true}))");
        await click('.leaflet-control-zoom-in');await click('.leaflet-control-zoom-out');
        await call('Browser.setPermission',{permission:{name:'geolocation'},setting:'denied',origin:base});
        await click('[data-locate]');await until("document.querySelector('[data-map-status]').textContent.includes('izin ditolak')");
        await shot('pacet-form-desktop');await shot('pacet-form-mobile',360,900);
        await click('[data-menu]');await click('[data-menu-close]');
        if(!await evaluate("document.querySelector('[data-files]').required && !document.querySelector('.form-card form').checkValidity()"))throw new Error('Required form fields not enforced');
        await go('/help','Bukti dan lokasi wajib');await shot('pacet-help-mobile',360,900);
        await writeFile(join(root,'docs','pacet-browser-results.json'),JSON.stringify({checks,browserErrors,flows:['login pelapor','map initializes without selected coordinates','choose center creates marker and coordinates','manual coordinate change','zoom in/out','geolocation denied shows fallback','required image/form validation','mobile menu open/close','help navigation']},null,2));
        console.log(JSON.stringify({checks:'passed',browserErrors}));
    } else {
    await login('admin');await shot('02-dashboard-admin');await shot('03-dashboard-mobile',360,900);
    await click('[data-menu]');if(!await evaluate("document.body.classList.contains('menu-open')"))throw new Error('Mobile navigation failed');await click('[data-menu-close]');
    await call('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
    if(!process.argv.includes('--visual-only')) {
    await go('/profile','Profil Anda');await shot('13-profil-admin');
    await go('/help','Panduan Pelaporan');await shot('14-panduan-desktop');
    await go('/complaints','Semua Laporan');await shot('04-laporan');
    await go('/admin/categories','Kategori Laporan');await click('[data-dialog="category-new"]');await until("document.querySelector('#category-new').open");await set('#category-new [name=name]','Kategori Uji Browser');await set('#category-new [name=description]','Kategori sementara untuk pengujian CRUD browser.');await click('#category-new form .primary');await until("document.body.innerText.includes('Kategori berhasil disimpan')");
    const categoryDialog=await evaluate("document.querySelector('.category-management:has(h2)') ? [...document.querySelectorAll('.category-management')].find(el=>el.innerText.includes('Kategori Uji Browser')).querySelector('[data-dialog]').dataset.dialog : null");
    await click(`[data-dialog="${categoryDialog}"]`);await set(`#${categoryDialog} [name=name]`,'Kategori Uji Diubah');await click(`#${categoryDialog} form .primary`);await until("document.body.innerText.includes('Kategori Uji Diubah')");
    await click(`[data-dialog="${categoryDialog}"]`);await evaluate("window.confirm=()=>true");await click(`#${categoryDialog} .danger`);await until("document.body.innerText.includes('Kategori berhasil dihapus')");await shot('05-kategori');
    await go('/admin/reports','Dari Suara');await shot('06-rekap');await logout();
    await login('pelapor');await go('/complaints/create','Sampaikan Suara');await shot('07-form-laporan');await shot('08-form-mobile',360,900);
    await call('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
    await go('/help','Bukti dan lokasi wajib');await shot('15-panduan-mobile',360,900);
    await go('/complaints/create','Sampaikan Suara');
    await call('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
    await set('[name=type]','aspiration');const cat=await evaluate("document.querySelector('[name=category_id] option:nth-child(2)').value");await set('[name=category_id]',cat);await set('[name=title]','Usulan perbaikan saluran air lingkungan');await set('[name=description]','SIMULASI UJI APLIKASI, BUKAN KEJADIAN NYATA. Warga mengusulkan pemeriksaan saluran air dan pencatatan jadwal pemeliharaan lingkungan.');await set('[name=location]','Titik uji di sekitar Desa Pacet');await set('[name=latitude]','-7.6670000');await evaluate("document.querySelector('[name=latitude]').dispatchEvent(new Event('change',{bubbles:true}))");await set('[name=longitude]','112.5380000');await evaluate("document.querySelector('[name=longitude]').dispatchEvent(new Event('change',{bubbles:true}))");await upload('[name="attachments[]"]',evidenceFixture);await click('.form-end button');await until("/\\/complaints\\/\\d+$/.test(location.pathname)&&document.body.innerText.includes('Laporan terkirim')");
    const complaintPath=await evaluate('location.pathname');await until("document.querySelector('[data-evidence-image]')?.naturalWidth>0");await shot('09-detail-pelapor');await logout();
    await login('admin');await go(complaintPath,'Usulan perbaikan saluran air lingkungan');
    for(const status of ['verified','processing','resolved']){
        await set('form[action$="/status"] [name=status]',status);
        await set('form[action$="/status"] [name=notes]',status==='resolved'?'SIMULASI: Usulan telah ditindaklanjuti dengan pemeriksaan dan rencana pemeliharaan.':'SIMULASI: Laporan ditinjau dan dikoordinasikan dengan pengelola desa.');
        if (status==='processing') {
            await set('form[action$="/status"] [name=follow_up_assignee]','Petugas fasilitas desa');
            await set('form[action$="/status"] [name=follow_up_action]','Periksa saluran dan susun jadwal pemeliharaan.');
            const today=await evaluate("document.querySelector('form[action$=\"/status\"] [name=follow_up_due_on]').min");
            await set('form[action$="/status"] [name=follow_up_due_on]',today);
        }
        await click('form[action$="/status"] button');
        await until("document.body.innerText.includes('Status laporan diperbarui')");
        if(status==='processing')await shot('rencana-admin');
        await pause(150);
    }
    await shot('10-detail-admin');await logout();await login('pelapor');await go(complaintPath,'Usulan telah ditindaklanjuti');await shot('11-tracking-selesai');await shot('19-tracking-mobile',360,1000);await shot('rencana-pelapor-mobile',360,1000);await go('/profile','Profil Anda');await shot('18-profil-pelapor');await logout();await login('admin');
    }
    await go('/dashboard','Dashboard');await shot('12-dashboard-final');
    if(browserErrors.length)throw new Error('Browser JS errors: '+browserErrors.join(';'));
    await writeFile(join(root,'docs',process.argv.includes('--visual-only')?'visual-results.json':'browser-results.json'),JSON.stringify({url:base,checkedAt:new Date().toISOString(),checks,browserErrors,flows:process.argv.includes('--visual-only')?['desktop/mobile rendering','mobile sidebar']:['login admin/pelapor','mobile sidebar','CRUD kategori','submit aspirasi','verified -> processing -> resolved','tracking dan tanggapan pelapor']},null,2));
    console.log(JSON.stringify({screenshots:checks.length,checks:'passed',browserErrors}));
    }
}finally{socket?.close();chrome.kill();await pause(400);await rm(profile,{recursive:true,force:true,maxRetries:5}).catch(()=>{})}
