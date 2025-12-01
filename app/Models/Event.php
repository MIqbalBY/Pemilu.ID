<?php

/**
 * Project     : Event Model for Pemilu.ID
 * Description : Model Laravel yang merepresentasikan tabel event, dengan atribut dan scope untuk status event.
 * Created by  : Muhammad Iqbal Baiduri Yamani
 * NRP         : 5026221103
 * Date        : 25/11/2025
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'event';              // nama tabel
    protected $primaryKey = 'ID_Event';      // PK non-standar
    public $incrementing = false;            // karena VARCHAR(16)
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ID_Event','Nama_Event','Waktu_Event','Status_Event','Isi_Event'
    ];

    protected $casts = [
        'Waktu_Event' => 'date',
        'Status_Event' => 'integer',
    ];

    // Konstanta status
    public const STATUS_PAST     = 0;
    public const STATUS_ONGOING  = 1;
    public const STATUS_UPCOMING = 2;

    // Scopes biar query bersih
    public function scopeOngoing($q)  { return $q->where('Status_Event', self::STATUS_ONGOING); }
    public function scopeUpcoming($q) { return $q->where('Status_Event', self::STATUS_UPCOMING); }
    public function scopePast($q)     { return $q->where('Status_Event', self::STATUS_PAST); }
}
