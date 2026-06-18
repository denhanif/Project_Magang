<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('schools', function (Blueprint $table) {
            $table->string('nip_wakasek_kurikulum')->nullable()->after('wakasek_kurikulum');
            $table->string('nip_wakasek_kesiswaan')->nullable()->after('wakasek_kesiswaan');
            $table->string('nip_wakasek_sarpras')->nullable()->after('wakasek_sarpras');
            $table->string('nip_wakasek_humas')->nullable()->after('wakasek_humas');
        });
    }

    public function down() {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'nip_wakasek_kurikulum', 'nip_wakasek_kesiswaan', 'nip_wakasek_sarpras', 'nip_wakasek_humas'
            ]);
        });
    }
};