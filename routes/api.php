<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController; // Import UserController

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rute yang memerlukan otentikasi (auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // Rute standar untuk mendapatkan data user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // --- FITUR PROFIL (Sesuai Sequence Diagram) ---

    // 1. Ambil Data Profil Lengkap (Read/Show Profile Data)
    Route::get('/profile/data', [UserController::class, 'showProfileData']);
    
    // 2. Edit Profile (Update Nama_Lengkap & Email dengan konfirmasi password)
    // PATCH /profile
    Route::patch('/profile', [UserController::class, 'updateProfile']); 

    // 3. Muat Form Upload (Langkah 1.1 di diagram Upload)
    // GET /upload-take-profile-picture
    Route::get('/upload-take-profile-picture', [UserController::class, 'showUploadForm']);
    
    // 4. Proses Upload Foto dan Simpan ke DB (Langkah 3.1: call updateUserData())
    // POST /update-user-data (Mengirimkan file)
    Route::post('/update-user-data', [UserController::class, 'updateUserData']); 
    
    // Opsional: Jika logout menggunakan API
    Route::post('/logout', [UserController::class, 'logout']); 
});

// Anda mungkin perlu menambahkan rute Login/Register di luar middleware 'auth:sanctum'
// Route::post('/login', [UserController::class, 'loginProcess']);  