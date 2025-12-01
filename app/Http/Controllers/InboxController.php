<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inbox;
use App\Models\Undangan; // Pastikan Anda sudah membuat model ini
use Illuminate\Support\Facades\Auth; // Auth tetap di-import, tapi tidak dipakai

class InboxController extends Controller
{
    /**
     * Menampilkan daftar inbox
     */
    public function index()
    {
        // ==============================================
        // PERUBAHAN: Dibuat untuk "Tamu"
        // ==============================================
        
        // 1. (Dinonaktifkan) Tidak lagi mengambil NIK user
        // $userNik = Auth::user()->NIK; 

        // 2. (Dinoaktifkan) Tidak lagi memfilter berdasarkan NIK
        // $inboxList = Inbox::where('NIK', $userNik)->get();

        // 3. (Baru) Ambil SEMUA pesan dari database
        $inboxList = Inbox::all();

        // 4. Kirim data ke view
        return view('inbox', compact('inboxList'));
    }


    /**
     * Menampilkan satu pesan detail
     */
    public function show($id) // $id adalah ID_Pesan
    {
        // 1. Selalu cari pesan di tabel 'inbox'
        $message = Inbox::findOrFail($id);

        // ==============================================
        // 2. (Dinonaktifkan) Cek keamanan NIK dihapus
        // ==============================================
        // if ($message->NIK != Auth::user()->NIK) {
        //      abort(403, 'Akses Ditolak');
        // }

        // ==============================================
        // 3. LOGIKA UNTUK MEMILIH VIEW
        // Cek apakah Subjek pesan mengandung kata "Relokasi"
        // ==============================================
        if (str_contains($message->Subjek, 'Relokasi')) {
            
            // JIKA IYA: Tampilkan view "Relokasi" (Jempol)
            return view('inbox-detail-relokasi', [
                'message' => $message
            ]);

        } else {
            
            // JIKA TIDAK: Tampilkan view "Undangan" (Surat Suara)
            
            $undangan = Undangan::where('ID_Undangan', $message->ID_Undangan)->first();

            if (!$undangan) {
                // Buat objek palsu agar halaman statis tidak error
                $undangan = new \stdClass();
            }

            // Arahkan ke file view asli Anda
            return view('inbox-detail', [
                'message' => $message,
                'undangan' => $undangan
            ]);
        }
    }
}