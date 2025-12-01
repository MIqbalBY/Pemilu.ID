<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\RelokasiTPS;

class RelokasiTPSController extends Controller
{
    public function form()
    {
        // CEK USER LOGIN
        if (!session()->has('NIK')) {
            return redirect('/signin')->with('error', 'Silakan login terlebih dahulu.');
        }

        $nik = session('NIK');

        $undangan = DB::table('undangan')->where('NIK', $nik)->first();
        $tpsAwal = $undangan ? $undangan->ID_TPS : null;

        return view('ganti-tps', [
            'tpsAwal' => $tpsAwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'alasan' => 'required|string|max:255',
            'dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:4096',
        ]);

        // Upload ke MinIO
        $path = Storage::disk('minio')->put('dokumen-relokasi', $request->file('dokumen'));
        $fileUrl = Storage::disk('minio')->url($path);

        // Simpan ke DB
        RelokasiTPS::create([
            'ID_TPS' => $request->ID_TPS,
            'ID_TPS_Awal' => $request->ID_TPS_Awal,
            'Alasan' => $request->alasan,
            'Dokumen_Pendukung' => $fileUrl,
            'Status_Relokasi' => 0,
        ]);

        return redirect()->route('terimakasih');
    }
}
