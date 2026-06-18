<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(): void {
        User::create([
            'name' => 'Pegawai Cabdin VII',
            'email' => 'admin@cabdin7.id',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'school_id' => null,
        ]);
        User::create([
            'name' => 'Admin SMKN 1 Skt',
            'email' => 'admin@smkn1surakarta.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'admin_sekolah',
            'school_id' => 1, 
        ]);
    }
}