<?php

/**
 * Project     : Event Controller for Pemilu.ID
 * Description : Controller Laravel yang mengelola tampilan daftar event (ongoing/upcoming/past), menangani aksi scan yang mengubah Status_Event ke past, menampilkan halaman menunggu, dan menyimpan ID event yang sudah discan ke session.
 * Created by  : Muhammad Iqbal Baiduri Yamani
 * NRP         : 5026221103
 * Date        : 25/11/2025
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        $events = DB::table('event')
            ->select('ID_Event','Nama_Event','Waktu_Event','Status_Event')
            ->orderBy('Waktu_Event','asc')
            ->get();

        // 1=ongoing, 2=upcoming, 0=past
        $ongoing  = $events->where('Status_Event', 1)->values();
        $upcoming = $events->where('Status_Event', 2)->values();
        $past     = $events->where('Status_Event', 0)->values();

        // pindahkan event yang sudah discan (di session) ke "past"
        $scanned = collect($request->session()->get('scanned_events', []));
        if ($scanned->isNotEmpty()) {
            $moveToPast = function ($collection) use (&$past, $scanned) {
                [$keep, $moved] = $collection->partition(
                    fn ($e) => !$scanned->contains($e->ID_Event)
                );
                $past = $past->merge($moved)->sortBy('Waktu_Event')->values();
                return $keep->values();
            };
            $ongoing  = $moveToPast($ongoing);
            $upcoming = $moveToPast($upcoming);
        }

        return view('events', compact('ongoing','upcoming','past'));
    }

    public function scan($id)
    {
        $event = DB::table('event')->where('ID_Event', $id)->first();
        abort_unless($event, 404);

        // Ubah status event menjadi 0 (past) saat scan
        DB::table('event')->where('ID_Event', $id)->update(['Status_Event' => 0]);

        // Ambil ulang event setelah update
        $event = DB::table('event')->where('ID_Event', $id)->first();

        $nextUrl = route('events.wait', $event->ID_Event);
        return view('scan', ['event' => $event, 'nextUrl' => $nextUrl]);
    }

    public function waiting($id)
    {
        $event = DB::table('event')->where('ID_Event', $id)->first();
        abort_unless($event, 404);

        $nextUrl = route('events.ok', $event->ID_Event);
        return view('waiting', ['event' => $event, 'nextUrl' => $nextUrl]);
    }

    public function approved($id, Request $request)
    {
        $event = DB::table('event')->where('ID_Event', $id)->first();
        abort_unless($event, 404);

        // simpan state discan di session (tanpa duplikat)
        $scanned = collect($request->session()->get('scanned_events', []))
            ->push($event->ID_Event)->unique()->values()->all();
        $request->session()->put('scanned_events', $scanned);

        // balik ke daftar
        $nextUrl = route('events.index');
        return view('approved', ['event' => $event, 'nextUrl' => $nextUrl]);
    }
}
