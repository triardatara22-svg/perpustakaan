<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kita tambahkan kolom role untuk membedakan Admin & Penghuni
            // Defaultnya 'penghuni' agar user baru tidak langsung jadi admin
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('penghuni')->after('email');
            }

            // Jika kolom status_kos belum ada, kita tambahkan di sini juga
            if (!Schema::hasColumn('users', 'status_kos')) {
                $table->integer('status_kos')->default(1)->after('role');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom saat rollback
            $table->dropColumn(['role', 'status_kos']);
        });
    }
};