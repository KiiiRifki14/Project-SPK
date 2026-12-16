<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            $table->string('status_pengesahan', 20)->default('draft')->after('alamat_instansi');
            $table->foreignId('disahkan_oleh')->nullable()->after('status_pengesahan')->constrained('users')->nullOnDelete();
            $table->timestamp('disahkan_pada')->nullable()->after('disahkan_oleh');
            $table->text('catatan_pengesahan')->nullable()->after('disahkan_pada');
        });
    }

    public function down(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('disahkan_oleh');
            $table->dropColumn(['status_pengesahan', 'disahkan_pada', 'catatan_pengesahan']);
        });
    }
};
