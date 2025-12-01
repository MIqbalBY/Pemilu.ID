<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TPS extends Model
{
    protected $table = 'tps';
    protected $primaryKey = 'ID_TPS';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ID_TPS',
        'Nama_TPS',
        'Alamat_TPS'
    ];

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'ID_TPS', 'ID_TPS');
    }
}
