<?php
namespace Database\Seeders;
use App\Models\{User,Category};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        if(app()->environment('production')) throw new \RuntimeException('Seeder demo tidak boleh dijalankan di production.');
        $admin=User::firstOrCreate(['email'=>'admin@aspirasiku.test'],['name'=>'Administrator Demo','password'=>Hash::make('Aspirasiku123!')]);
        $admin->forceFill(['role'=>'admin'])->save();
        User::firstOrCreate(['email'=>'pelapor@aspirasiku.test'],['name'=>'Pelapor Demo','password'=>Hash::make('Aspirasiku123!')]);
        foreach(['Jalan dan Fasilitas Umum','Pelayanan Desa','Teknologi Informasi','Kebersihan','Keamanan','Administrasi','Lainnya'] as $name) Category::firstOrCreate(['name'=>$name],['description'=>'Pengaduan dan aspirasi terkait '.strtolower($name).'.']);
        // New installations start empty: no invented incident photos or coordinates.
    }
}
