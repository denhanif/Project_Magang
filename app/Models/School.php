<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model {
    use HasFactory;

    protected $fillable = [
        'nama_sekolah', 'logo', 'npsn', 'nss', 'status_sekolah', 'akreditasi', 'tahun_berdiri',
        'alamat_lengkap', 'telepon', 'whatsapp', 'email', 'website',
        'nama_kepsek', 'nip_kepsek',
        
        // Jajaran Wakasek & NIP
        'wakasek_kurikulum', 'nip_wakasek_kurikulum',
        'wakasek_kesiswaan', 'nip_wakasek_kesiswaan',
        'wakasek_sarpras', 'nip_wakasek_sarpras',
        'wakasek_humas', 'nip_wakasek_humas',
        
        // Operator Sekolah
        'nama_operator', 'kontak_operator',
        
        // Statistik (Diperbarui dengan Gender)
        'total_siswa', 'siswa_laki', 'siswa_perempuan', 'jumlah_guru', 'jumlah_tendik',
        
        // Profil, Jurusan Dinamis & Fasilitas
        'visi', 'misi', 'moto', 'program_keahlian', 'jurusan_kurikulum', // jurusan_kurikulum ditambahkan
        'fasilitas_utama', 'fasilitas_pendukung', 'ekstrakurikuler', 'prestasi'
    ];

    // INI SANGAT PENTING: Mengubah data array dari form menjadi format JSON secara otomatis
    protected $casts = [
        'jurusan_kurikulum' => 'array',
    ];

    public function users() {
        return $this->hasMany(User::class, 'school_id');
    }
}