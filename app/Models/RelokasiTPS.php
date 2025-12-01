<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RelokasiTPS extends Model
{
    use HasFactory;

    protected $table = 'relokasi_tps';
    protected $primaryKey = 'ID_FormRelokasi';
    public $timestamps = false;

    protected $fillable = [
        'ID_TPS',
        'ID_TPS_Awal',
        'Alasan',
        'Dokumen_Pendukung',
        'Status_Relokasi',
    ];
}
