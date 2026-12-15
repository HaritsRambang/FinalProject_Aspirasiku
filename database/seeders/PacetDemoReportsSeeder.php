<?php

namespace Database\Seeders;

use App\Models\{Attachment, Category, Complaint, Response, StatusHistory, User};
use App\Services\ComplaintService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB, Storage};

class PacetDemoReportsSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local') || DB::connection()->getDatabaseName() !== 'aspirasiku_pbkk_fp_2026') {
            throw new \RuntimeException('Reset hanya untuk database demo lokal Aspirasiku.');
        }
        $admin = User::where('email','admin@aspirasiku.test')->where('role','admin')->firstOrFail();
        $user = User::where('email','pelapor@aspirasiku.test')->firstOrFail();
        $rows = [
            ['complaint','submitted','Jalan dan Fasilitas Umum','Jalan lingkungan berlubang','Permukaan jalan berlubang mengganggu perjalanan warga. Mohon pemeriksaan dan penentuan perbaikan.',1],
            ['aspiration','submitted','Kebersihan','Usulan tempat sampah terpilah','Warga mengusulkan tempat sampah terpilah dan jadwal pengangkutan yang mudah diketahui.',2],
            ['complaint','verified','Jalan dan Fasilitas Umum','Saluran drainase tersumbat','Saluran air tertutup endapan sehingga aliran terhambat saat hujan. Mohon pembersihan saluran.',3],
            ['aspiration','verified','Pelayanan Desa','Usulan papan informasi layanan desa','Warga mengusulkan papan informasi persyaratan dan jam pelayanan agar kunjungan lebih terarah.',1],
            ['complaint','processing','Keamanan','Lampu penerangan jalan tidak menyala','Lampu penerangan pada titik uji tidak menyala. Warga meminta pemeriksaan instalasi dan penggantian bila diperlukan.',2],
            ['aspiration','processing','Teknologi Informasi','Usulan informasi layanan melalui situs desa','Warga mengusulkan halaman informasi persyaratan administrasi yang dapat dibaca sebelum datang ke layanan.',1],
            ['complaint','resolved','Kebersihan','Tumpukan sampah di tepi saluran','Tumpukan sampah menghambat saluran. Mohon penanganan dan informasi jadwal pengangkutan berikutnya.',2],
            ['aspiration','resolved','Administrasi','Usulan daftar persyaratan surat yang mudah dibaca','Warga mengusulkan daftar persyaratan surat dengan tulisan besar pada area pelayanan agar dapat dibaca semua pengunjung.',3],
            ['complaint','rejected','Jalan dan Fasilitas Umum','Laporan ulang kerusakan jalan yang sama','Laporan ini merupakan contoh duplikat kejadian jalan berlubang untuk demonstrasi penolakan dengan alasan.',1],
            ['aspiration','rejected','Lainnya','Usulan kegiatan yang belum memiliki rincian','Usulan kegiatan warga belum mencantumkan tujuan dan sasaran yang dapat diverifikasi. Contoh keputusan penolakan disertai arahan perbaikan.',1],
            ['complaint','cancelled','Keamanan','Koreksi lokasi lampu yang dilaporkan','Pelapor menyadari gambar dan titik yang dipilih bukan lokasi yang dimaksud. Contoh pembatalan sebelum verifikasi.',1],
            ['aspiration','cancelled','Pelayanan Desa','Pembatalan usulan jadwal layanan','Pelapor ingin menggabungkan usulan jadwal layanan dengan masukan warga lain sebelum mengirim ulang.',2],
        ];
        $oldPaths = Attachment::pluck('file_path')->all();
        $newPaths = [];
        $tempFiles = [];
        $service = app(ComplaintService::class);
        try {
            DB::transaction(function () use ($rows,$admin,$user,$service,&$newPaths,&$tempFiles) {
                StatusHistory::query()->delete();
                Response::query()->delete();
                Attachment::query()->delete();
                Complaint::query()->delete();
                foreach ($rows as $i => [$type,$target,$categoryName,$title,$description,$imageCount]) {
                    $category = Category::firstOrCreate(['name'=>$categoryName],['is_active'=>true]);
                    $category->update(['is_active'=>true]);
                    $date = now()->subDays(13-$i)->setTime(9,0);
                    $lat = -7.6666911 + ($i-6)*0.00015;
                    $lng = 112.5380782 + ($i%4-2)*0.0002;
                    $files = [];
                    for ($j=1;$j<=$imageCount;$j++) {
                        $tmp = tempnam(sys_get_temp_dir(),'pacet-demo-');
                        $tempFiles[]=$tmp;
                        $image=imagecreatetruecolor(1000,660);
                        $white=imagecolorallocate($image,248,250,247);
                        $green=imagecolorallocate($image,22,77,54);
                        $gray=imagecolorallocate($image,90,105,95);
                        imagefill($image,0,0,$white);
                        imagefilledrectangle($image,0,0,1000,100,$green);
                        imagestring($image,5,35,38,'SIMULASI BUKTI - BUKAN FOTO KEJADIAN NYATA',$white);
                        imagestring($image,5,35,125,'ASPIRASIKU | DESA PACET, MOJOKERTO',$green);
                        imagestring($image,5,35,170,$title,$green);
                        imagestring($image,4,35,210,'Lampiran '.$j.' dari '.$imageCount.' | Data demonstrasi fitur pelaporan',$gray);
                        imagerectangle($image,90,275,910,490,$green);
                        imageline($image,90,380,910,380,$gray);
                        imageellipse($image,500,380,65,65,$green);
                        imagestring($image,4,375,430,'SKEMA TITIK LAPORAN UJI',$green);
                        imagestring($image,4,35,535,sprintf('Koordinat simulasi: %.7f, %.7f',$lat,$lng),$green);
                        imagestring($image,4,35,570,'Gambar ini hanya untuk pengujian upload dan akses bukti privat.',$gray);
                        imagestring($image,4,35,600,'Tidak membuktikan adanya kondisi tersebut di Desa Pacet.',$gray);
                        imagepng($image,$tmp);imagedestroy($image);
                        $files[]=new UploadedFile($tmp,'simulasi-pacet-'.($i+1).'-'.$j.'.png','image/png',null,true);
                    }
                    $c=$service->save($user,[
                        'type'=>$type,'category_id'=>$category->id,'title'=>'[DEMO] '.$title,
                        'description'=>'SIMULASI, BUKAN KEJADIAN NYATA. '.$description.' Gambar merupakan skema uji, bukan foto lapangan. Koordinat hanya titik demonstrasi di sekitar pusat peta Pacet.',
                        'location'=>'Titik uji '.($i+1).' sekitar Desa Pacet (bukan lokasi kejadian nyata)',
                        'incident_date'=>$date->toDateString(),'latitude'=>$lat,'longitude'=>$lng,
                    ],$files);
                    $newPaths=array_merge($newPaths,$c->attachments()->pluck('file_path')->all());
                    $c->forceFill(['created_at'=>$date,'updated_at'=>$date])->save();
                    $c->histories()->update(['created_at'=>$date]);
                    $c->attachments()->update(['created_at'=>$date]);
                    $steps=match($target){
                        'verified'=>['verified'],'processing'=>['verified','processing'],
                        'resolved'=>['verified','processing','resolved'],'rejected'=>['rejected'],
                        'cancelled'=>['cancelled'],default=>[],
                    };
                    foreach($steps as $step) {
                        $note=match($step){
                            'verified'=>'SIMULASI: gambar dan lokasi sudah ditinjau; informasi cukup untuk ditindaklanjuti.',
                            'processing'=>$type==='aspiration'?'SIMULASI: usulan dibahas oleh pengelola pelayanan. Rencana: menyusun materi informasi, memeriksa isinya, lalu memasangnya. Target uji: dua hari setelah verifikasi.':'SIMULASI: koordinator fasilitas menerima laporan. Rencana: pemeriksaan lokasi dan perbaikan oleh petugas terkait. Target uji: dua hari setelah verifikasi.',
                            'resolved'=>$type==='aspiration'?'SIMULASI HASIL: daftar persyaratan telah disusun, diperiksa pengelola administrasi, dan dipasang pada area pelayanan. Usulan ditutup karena keluaran yang diminta sudah tersedia, bukan hanya karena telah dibaca.':'SIMULASI HASIL: sampah telah diangkut dan saluran dibersihkan. Pengelola mengecek kembali aliran air dan mencatat jadwal pemantauan. Penanganan selesai pada skenario demo.',
                            'rejected'=>$type==='aspiration'?'SIMULASI KEPUTUSAN: usulan belum dapat dinilai karena tujuan dan sasaran kegiatan tidak jelas. Pelapor dapat mengirim usulan baru yang lebih lengkap.':'SIMULASI KEPUTUSAN: laporan duplikat kasus jalan berlubang yang sudah terdaftar. Penanganan dilanjutkan pada laporan pertama.',
                            'cancelled'=>'SIMULASI: pelapor membatalkan sebelum verifikasi untuk memperbaiki atau menggabungkan isi laporan.',
                        };
                        $plan = $step === 'processing' ? [
                            'follow_up_assignee' => $type === 'aspiration' ? 'Pengelola pelayanan' : 'Koordinator fasilitas',
                            'follow_up_action' => $note,
                            'follow_up_due_on' => now()->addDays(2)->toDateString(),
                        ] : [];
                        $service->transition($c,$step==='cancelled'?$user:$admin,$step,$note,$plan);
                    }
                    $history=$c->histories()->get();
                    foreach($history as $j=>$event) $event->update(['created_at'=>$date->copy()->addHours($j*4)]);
                    if(in_array($target,['verified','processing'])) $c->responses()->create(['admin_id'=>$admin->id,'message'=>$target==='verified'?'SIMULASI: laporan telah diverifikasi. Pengelola akan menentukan penanggung jawab dan rencana tindak lanjut.':'SIMULASI PROGRES: pemeriksaan awal selesai. Pelaksanaan sedang berjalan sesuai rencana; hasil akan dicatat sebelum status Selesai.','created_at'=>$date->copy()->addHours(9)]);
                    if($target==='resolved') {
                        $c->responses()->update(['created_at'=>$date->copy()->addHours(12)]);
                        $c->forceFill(['resolved_at'=>$date->copy()->addHours(12)])->save();
                    }
                    $c->forceFill(['updated_at'=>$date->copy()->addHours(count($steps)*4)])->save();
                }
            });
        } catch(\Throwable $e) {
            Storage::disk('local')->delete($newPaths);
            throw $e;
        } finally {
            foreach($tempFiles as $tmp) if(is_file($tmp)) unlink($tmp);
        }
        foreach($oldPaths as $path) {
            if(str_starts_with($path,'evidence/') && !str_contains($path,'..') && !Attachment::where('file_path',$path)->exists()) Storage::disk('local')->delete($path);
        }
        foreach(Complaint::with('attachments')->get() as $c) {
            if($c->latitude===null || $c->longitude===null || $c->attachments->isEmpty()) throw new \RuntimeException('Data demo tidak lengkap.');
            foreach($c->attachments as $file) {
                $path=Storage::disk('local')->path($file->file_path);
                if(!is_file($path)||!getimagesize($path)||filesize($path)>5*1024*1024) throw new \RuntimeException('Bukti demo tidak valid.');
            }
        }
        $this->command->info('Selesai: '.Complaint::count().' laporan, '.Attachment::count().' gambar, '.StatusHistory::count().' riwayat, '.Response::count().' tanggapan.');
        $this->command->line(Complaint::selectRaw('type, status, COUNT(*) as total')->groupBy('type','status')->get()->toJson(JSON_PRETTY_PRINT));
    }
}
