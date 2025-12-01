<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UpdateProfileRequest extends FormRequest
{
    public function authorize()
    {
        return Auth::check();
    }

    public function rules()
    {
        $userNIK = Auth::user() ? Auth::user()->NIK : null;

        return [
            'Nama_Lengkap' => ['required', 'string', 'max:255'], 
            'Email' => [
                'required',
                'email',
                'max:255',
                // Pastikan unik di tabel 'user', tetapi abaikan NIK pengguna saat ini.
                Rule::unique('user', 'Email')->ignore($userNIK, 'NIK'), 
            ],
            
            // Verifikasi password lama
            'current_password' => ['required', 'string', 'current_password:web'], 
        ];
    }
    
    public function messages()
    {
        return [
            'Nama_Lengkap.required' => 'Nama Lengkap wajib diisi.',
            'Email.unique' => 'Alamat email ini sudah digunakan oleh pengguna lain.',
            'current_password.required' => 'Konfirmasi password saat ini wajib diisi.',
            'current_password.current_password' => 'Konfirmasi password saat ini salah. Perubahan dibatalkan.',
        ];
    }
}