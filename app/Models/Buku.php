<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    // Daftarkan semua kolom yang boleh diisi secara massal
    protected $fillable = [
        'user_id',        // <--- WAJIB DITAMBAH AGAR RIWAYAT MUNCUL
        'judul',
        'penulis',
        'tahun',
        'bukti_transfer'  // <--- TAMBAH INI JUGA AGAR BUKTI PEMBAYARAN TERSIMPAN
    ];

    /**
     * Relasi ke User (Penghuni)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}