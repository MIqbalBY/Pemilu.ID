<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inbox extends Model
{
    use HasFactory;

    protected $table = 'inbox'; // ganti dengan nama tabel sebenarnya
    protected $primaryKey = 'ID_Pesan';

    // Jika kolom timestamp berbeda atau tidak ada
    public $timestamps = false;
}
