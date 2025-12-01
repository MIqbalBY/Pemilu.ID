<?php

namespace App\Http\Controllers;

use App\Models\Foto;

class FotoController extends Controller
{
    // GET FOTO BY TPS ID
    public function getFotoByTPS($ID_TPS)
    {
        $fotos = Foto::where('ID_TPS', $ID_TPS)->get();

        return response()->json([
            'status' => 'found',
            'data' => $fotos
        ]);
    }
}
