<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('schools', function (Blueprint $table) {
            // Tambah kolom siswa laki & perempuan
            $table->integer('siswa_laki')->nullable()->after('total_siswa');
            $table->integer('siswa_perempuan')->nullable()->after('siswa_laki');
            
            // Tambah kolom array JSON untuk jurusan & kurikulum
            $table->json('jurusan_kurikulum')->nullable()->after('program_keahlian');
            
            // Hapus kolom kurikulum lama yang berdiri sendiri
            $table->dropColumn('kurikulum');
        });
    }

    public function down() {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn(['siswa_laki', 'siswa_perempuan', 'jurusan_kurikulum']);
            $table->string('kurikulum')->nullable();
        });
    }
};