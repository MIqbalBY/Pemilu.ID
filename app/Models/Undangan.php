<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Undangan extends Model
{
    use HasFactory;

    /**
     * ==========================================================
     * TAMBAHKAN BARIS INI:
     * Ini memberitahu Laravel bahwa nama tabel yang benar adalah 'undangan'.
     * ==========================================================
     */
    protected $table = 'undangan'; 

    /**
     * Anda juga mungkin perlu ini karena ID_Undangan Anda
     * adalah string (cth: 'INV001'), bukan angka.
     */
    protected $primaryKey = 'ID_Undangan'; // Sesuai diagram Anda
    public $incrementing = false;       // Matikan auto-increment
    protected $keyType = 'string';    // Tipe kuncinya adalah string

    // Tambahkan ini jika tabel Anda tidak punya kolom created_at dan updated_at
    public $timestamps = false;
}