<?php

namespace App\Exports;

use App\Models\Buku; // Menggunakan model Buku sesuai project kamu
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, WithEvents
{
    /**
    * Ambil data dari tabel buku
    */
    public function collection()
    {
        return Buku::all();
    }

    /**
    * Membuat Judul Kolom di Excel
    */
    public function headings(): array
    {
        return [
            'No',
            'Nama Penghuni',
            'No. Kamar',
            'Lama Sewa',
            'Total Bayar',
            'Status'
        ];
    }

    /**
    * Merapikan format data sesuai kolom di database project kamu
    */
    public function map($buku): array
    {
        static $no = 1;
        
        // Logika perhitungan harga (Sesuai dengan di Controller: 1.5jt per bulan/tahun)
        $hargaPerUnit = 1500000; 
        $totalBayar = $buku->tahun * $hargaPerUnit;

        return [
            $no++,
            $buku->judul,                      // Nama Penghuni
            'Kamar ' . $buku->penulis,         // Nomor Kamar
            $buku->tahun . ' Bulan',           // Lama Sewa
            'Rp ' . number_format($totalBayar, 0, ',', '.'),
            'Lunas'                            // Status default
        ];
    }

    /**
    * FUNGSI PENGUNCIAN (Password: cilado123)
    */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Mengaktifkan proteksi sheet
                $sheet->getProtection()->setSheet(true);
                
                // Set password agar file tidak bisa diedit sembarangan
                $sheet->getProtection()->setPassword('cilado123');

                // Membatasi modifikasi struktur (Baris/Kolom)
                $sheet->getProtection()->setInsertColumns(true);
                $sheet->getProtection()->setInsertRows(true);
                $sheet->getProtection()->setDeleteColumns(true);
                $sheet->getProtection()->setDeleteRows(true);
            },
        ];
    }
}