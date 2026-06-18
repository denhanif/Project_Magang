<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('schools', function (Blueprint $table) {
            // Kolom Wakasek
            $table->string('wakasek_kurikulum')->nullable()->after('nip_kepsek');
            $table->string('wakasek_kesiswaan')->nullable()->after('wakasek_kurikulum');
            $table->string('wakasek_sarpras')->nullable()->after('wakasek_kesiswaan');
            $table->string('wakasek_humas')->nullable()->after('wakasek_sarpras');
            
            // Kolom Operator
            $table->string('nama_operator')->nullable()->after('wakasek_humas');
            $table->string('kontak_operator')->nullable()->after('nama_operator');
            
            // Catatan: Kolom 'kurikulum' lama bisa dibiarkan saja atau dihapus nanti.
            // Kita akan menggunakan kolom 'program_keahlian' untuk menyimpan Jurusan + Kurikulumnya.
        });
    }

    public function down() {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'wakasek_kurikulum', 'wakasek_kesiswaan', 'wakasek_sarpras', 'wakasek_humas',
                'nama_operator', 'kontak_operator'
            ]);
        });
    }
};