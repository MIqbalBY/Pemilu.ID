<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'user';
    protected $primaryKey = 'NIK';
    
    // TAMBAHAN PENTING 1: Matikan auto-increment karena NIK diinput manual
    public $incrementing = false; 
    
    // TAMBAHAN PENTING 2: Pastikan tipe data primary key string/int
    protected $keyType = 'string'; // Atau 'int' jika di DB tipe datanya Integer

    public $timestamps = false;

    protected $fillable = [
        'NIK',
        'Nama_Lengkap',
        'Email',
        'Password',
        'Foto_KTP',
        'Foto_Profil',
        'Status_Akun',
        'Kode_OTP'
    ];

    protected $hidden = ['Password'];

    // TAMBAHAN PENTING 3: Override password auth
    // Tanpa ini, Login akan GAGAL karena Laravel mencari kolom 'password' (huruf kecil)
    public function getAuthPassword()
    {
        return $this->Password;
    }

    public function undangan()
    {
        return $this->hasMany(Undangan::class, 'NIK', 'NIK');
    }

    public function inbox()
    {
        return $this->hasMany(Inbox::class, 'NIK', 'NIK');
    }
}