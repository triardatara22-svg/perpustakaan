<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambah kolom user_id.
     */
    public function up(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            // Menambahkan kolom user_id setelah kolom id
            // Kita gunakan unsignedBigInteger karena id user biasanya bertipe itu
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            
            // Opsional: Jika ingin menghubungkan secara resmi ke tabel users
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Batalkan migrasi (Hapus kolom jika rollback).
     */
    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};