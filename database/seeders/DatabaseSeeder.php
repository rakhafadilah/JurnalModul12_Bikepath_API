<?php

namespace Database\Seeders;

use App\Models\JalurSepeda;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@bikepath.test'], [
            'name' => 'Admin Bikepath',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $jalur = [
            ['Dago - Lembang', 'Bandung', 'Simpang Dago', 'Lembang', 16.5, 'Sulit', 'Tanjakan panjang dengan pemandangan pegunungan.'],
            ['Braga - Cihampelas', 'Bandung', 'Jalan Braga', 'Cihampelas', 6.2, 'Mudah', 'Rute santai perkotaan, cocok untuk pemula.'],
            ['Telkom University Loop', 'Bandung', 'Gerbang Telkom University', 'Gerbang Telkom University', 9.8, 'Sedang', 'Lingkar kampus dan sekitar Bojongsoang.'],
            ['Lembang - Ciater', 'Subang', 'Lembang', 'Ciater', 24.0, 'Sulit', 'Jalur perkebunan teh dengan tanjakan.'],
        ];
        foreach ($jalur as [$nama, $kota, $awal, $akhir, $km, $lvl, $desc]) {
            JalurSepeda::firstOrCreate(['nama' => $nama], [
                'kota' => $kota, 'titik_awal' => $awal, 'titik_akhir' => $akhir,
                'jarak_km' => $km, 'tingkat_kesulitan' => $lvl, 'deskripsi' => $desc,
            ]);
        }
    }
}
