<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\School;

class SchoolSeeder extends Seeder {
    public function run(): void {
        School::create([
            'nama_sekolah' => 'SMK Negeri 1 Surakarta',
            'npsn' => '20300123',
            'alamat_lengkap' => 'Jl. Sungai Kapuas No.28, Kedung Lumbu, Kec. Pasar Kliwon, Kota Surakarta',
            'status_sekolah' => 'Negeri',
            'akreditasi' => 'A',
            'nama_kepsek' => 'Drs. H. M. Kholiq',
        ]);
    }
}