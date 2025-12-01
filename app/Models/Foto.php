<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    protected $table = 'foto';
    protected $primaryKey = 'ID_Foto';
    public $timestamps = false;

    protected $fillable = [
        'URL_Foto',
        'ID_TPS'
    ];

    public function tps()
    {
        return $this->belongsTo(TPS::class, 'ID_TPS', 'ID_TPS');
    }
}
