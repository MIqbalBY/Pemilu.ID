<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TPS;

class TPSController extends Controller
{
    // LOAD VIEW MAPS
    public function renderStaticMaps()
    {
        return view('maps');
    }

    // SEARCH TPS BY NAME OR ID
    public function checkTPS(Request $request)
    {
        $keyword = $request->input('q');

        $tps = TPS::where('Nama_TPS', 'LIKE', "%$keyword%")
                ->orWhere('ID_TPS', 'LIKE', "%$keyword%")
                ->first();

        if (!$tps) {
            return response()->json([
                'status' => 'not_found'
            ]);
        }

        return response()->json([
            'status' => 'found',
            'data' => $tps
        ]);
    }
}
