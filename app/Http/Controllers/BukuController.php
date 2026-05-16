<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel as FastExcel; 
use App\Exports\LaporanExport;
// Import DomPDF
use Barryvdh\DomPDF\Facade\Pdf;

class BukuController extends Controller
{
    /**
     * Menampilkan dashboard dengan filter role
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = $user ? trim(strtolower($user->role)) : 'guest';
        $requestDisplay = $request->query('display');

        if ($role === 'admin') {
            $display = ($requestDisplay === 'penghuni') ? 'penghuni' : null;
        } else {
            if ($requestDisplay !== 'penghuni') {
                return redirect()->route('buku.index', ['display' => 'penghuni']);
            }
            $display = 'penghuni';
        }

        $query = Buku::query();
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('penulis', 'like', '%' . $request->search . '%');
        }
        
        $buku = $query->latest()->get();
        
        $adminAccount = User::where('role', 'admin')->first();
        $statusKos = $adminAccount ? $adminAccount->status_kos : 1;

        return view('buku.index', compact('buku', 'statusKos', 'display'));
    }

    /**
     * FITUR RIWAYAT
     */
    public function riwayat()
    {
        $user = Auth::user();
        $pesananSaya = Buku::where('user_id', $user->id)->latest()->get();

        return view('buku.riwayat', compact('pesananSaya'));
    }

    /**
     * Menyimpan data pemesanan kos
     */
    public function tambah(Request $request)
    {
        $admin = User::where('role', 'admin')->first(); 
        if ($admin && $admin->status_kos == 0) {
            return redirect()->back()->with('error', 'Maaf, pendaftaran gagal karena kos sudah penuh!');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string',
            'tahun' => 'required|numeric',
            'bukti_transfer' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['bukti_transfer']);
        $data['user_id'] = Auth::id();

        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $namaFile = time() . '_bukti_' . str_replace(' ', '_', $file->getClientOriginalName());
            
            // Masuk ke storage/app/public/bukti_pembayaran
            $file->storeAs('bukti_pembayaran', $namaFile, 'public');
            
            $data['bukti_transfer'] = $namaFile;
        }

        Buku::create($data);
        
        return redirect()->route('buku.riwayat')->with('success', 'Pemesanan kos berhasil dikirim!');
    }

    /**
     * FITUR 1: Cetak Semua Laporan PDF (Admin)
     */
    public function cetak_pdf()
    {
        $pesanan = Buku::latest()->get();
        // Pastikan nama file view-nya laporan_pdf.blade.php
        $pdf = Pdf::loadView('buku.laporan_pdf', compact('pesanan'));
        
        return $pdf->stream('laporan-transaksi-koscilado.pdf');
    }

    /**
     * FITUR 2: Cetak Struk Per Transaksi (BARU!)
     * Untuk cetak nota satu orang saja
     */
    public function cetak_struk($id)
    {
        $item = Buku::findOrFail($id);
        $pdf = Pdf::loadView('buku.struk_pdf', compact('item'));
        
        return $pdf->stream('struk-koscilado-'.$item->judul.'.pdf');
    }

    /**
     * Fitur Profile & Admin lainnya
     */
    public function profile()
    {
        return view('buku.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function laporan()
    {
        $buku = Buku::latest()->get();
        return view('buku.laporan', compact('buku'));
    }

    public function setting()
    {
        $statusKos = Auth::user()->status_kos;
        return view('buku.setting', compact('statusKos'));
    }

    public function updateSetting(Request $request)
    {
        $request->validate(['status' => 'required|in:0,1']);
        $user = Auth::user();
        $user->status_kos = $request->status;
        $user->save();
        
        return redirect()->back()->with('success', 'Status ketersediaan kos berhasil diubah!');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->update($request->all());
        return redirect()->route('buku.index')->with('success', 'Data berhasil diupdate!');
    }

    public function hapus($id)
    {
        $buku = Buku::findOrFail($id);
        if ($buku->bukti_transfer) {
            Storage::disk('public')->delete('bukti_pembayaran/' . $buku->bukti_transfer);
        }
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Data telah dihapus!');
    }

    public function exportExcel()
    {
        return FastExcel::download(new LaporanExport, 'Laporan_Keuangan_Kos_Cilado.xlsx');
    }
}