<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambah kolom bukti_transfer.
     */
    public function up(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            // Menambahkan kolom bukti_transfer setelah kolom tahun
            // Kita pakai nullable() agar jika user tidak upload foto, aplikasi tidak error
            $table->string('bukti_transfer')->nullable()->after('tahun');
        });
    }

    /**
     * Batalkan migrasi (Hapus kolom).
     */
    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn('bukti_transfer');
        });
    }
};