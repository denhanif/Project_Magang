<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('npsn')->unique();
            $table->string('nss')->nullable();
            $table->enum('status_sekolah', ['Negeri', 'Swasta'])->default('Negeri');
            $table->string('akreditasi')->nullable();
            $table->string('tahun_berdiri')->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('telepon')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->text('media_sosial')->nullable();
            $table->string('nama_kepsek')->nullable();
            $table->string('nip_kepsek')->nullable();
            $table->integer('jumlah_guru')->default(0);
            $table->integer('jumlah_tendik')->default(0);
            $table->integer('total_siswa')->default(0);
            $table->integer('total_rombel')->default(0);
            $table->string('kurikulum')->nullable();
            $table->text('program_keahlian')->nullable();
            $table->text('program_unggulan')->nullable();
            $table->text('fasilitas_utama')->nullable();
            $table->text('fasilitas_pendukung')->nullable();
            $table->text('fasilitas_umum')->nullable();
            $table->text('ekstrakurikuler')->nullable();
            $table->text('prestasi')->nullable();
            $table->text('visi')->nullable();
            $table->text('misi')->nullable();
            $table->text('tujuan')->nullable();
            $table->text('moto')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('schools');
    }
};