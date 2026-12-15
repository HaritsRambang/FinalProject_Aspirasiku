<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        foreach(['Fasilitas Kampus'=>'Jalan dan Fasilitas Umum','Layanan Akademik'=>'Pelayanan Desa'] as $old=>$new) {
            if(!DB::table('categories')->where('name',$new)->exists()) DB::table('categories')->where('name',$old)->update(['name'=>$new,'description'=>'Pengaduan dan aspirasi terkait '.strtolower($new).'.']);
        }
        // Only previously generated synthetic records are adapted; citizen reports remain intact.
        $titles=['Contoh: perbaikan jalan lingkungan','Contoh: jadwal pelayanan desa','Contoh: akses informasi layanan desa','Contoh: pengelolaan sampah lingkungan','Contoh: penerangan jalan','Contoh: perawatan fasilitas umum'];
        foreach(DB::table('complaints')->where('description','like','Data demonstrasi sintetis.%')->get() as $i=>$c) DB::table('complaints')->where('id',$c->id)->update(['title'=>$titles[$i%count($titles)],'description'=>'Data demonstrasi sintetis untuk layanan Desa Pacet. Bukan kejadian nyata. Bukti dan koordinat belum tersedia pada contoh lama ini.','location'=>'Desa Pacet (contoh, bukan lokasi kejadian)']);
    }
    public function down(): void { /* Content adaptation intentionally preserves historical records. */ }
};
