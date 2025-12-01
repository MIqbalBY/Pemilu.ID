<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\EventController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TPSController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\RelokasiTPSController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route untuk reset session event yang sudah discan
Route::get('/reset-events-session', function (Request $request) {
    $request->session()->forget('scanned_events');
    return redirect()->route('events.index');
});

// =========================
// LANDING & AUTH
// =========================
Route::get('/', fn () => view('landing'))->name('landing');

Route::get('/signin', [UserController::class, 'showSignin'])->name('signin');
Route::post('/signin', [UserController::class, 'loginProcess'])->name('login.process');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return view('register');
});

// Route::post('/register', [UserController::class, 'registerProcess'])->name('register.process');

Route::post('/upload-ktp', [UserController::class, 'uploadKTPStore'])->name('uploadKTP.store');
Route::post('/register-process', [UserController::class, 'registerProcess'])->name('register.process');



// =========================
// REGISTER → Upload / Ambil Foto KTP
// =========================
Route::get('/upload-ambil-foto', fn () => view('uploadambilfoto'))->name('uploadambilfoto');
Route::post('/upload-ambil-foto', [UserController::class, 'uploadKTPStore'])->name('uploadKTP.store');

Route::get('/camera', fn () => view('camera'))->name('camera'); // Kamera khusus KTP


// =========================
// HOME PAGE
// =========================
Route::get('/home', fn () => view('homepage'))->name('home');


// =========================
// INBOX
// =========================
Route::get('/inbox', [InboxController::class, 'index'])->name('inbox');
Route::get('/inbox/{id}', [InboxController::class, 'show'])->name('inbox.show');


// =========================
// SCAN QR + PASSWORD (Iqbal)
// =========================
Route::view('/scan', 'scan')->name('scan.page');
Route::view('/scan/password', 'scan.password')->name('scan.password');

use Illuminate\Support\Facades\Hash;

Route::post('/scan/password', function (Request $request) {
    $request->validate([
        'password' => ['required', 'min:6']
    ]);

    if (!auth()->check()) {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => false, 'message' => 'Unauthenticated'], 401);
        }
        return redirect()->route('signin');
    }

    $user = auth()->user();
    // Use the model's auth password (custom column `Password`) via getAuthPassword()
    if (!Hash::check($request->password, $user->getAuthPassword())) {
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['ok' => false, 'message' => 'Password yang dimasukkan salah'], 422);
        }
        return back()->withErrors(['password' => 'Password yang dimasukkan salah']);
    }

    if ($request->wantsJson() || $request->ajax()) {
        return response()->json(['ok' => true, 'next' => route('events.index')]);
    }

    return redirect()->route('events.index')->with('ok', 'Password accepted.');
})->name('scan.password.submit');


// =========================
// EVENTS (Iqbal)
// =========================
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/scan/{id}', [EventController::class, 'scan'])->name('events.scan');
Route::get('/events/wait/{id}', [EventController::class, 'waiting'])->name('events.wait');
Route::get('/events/ok/{id}', [EventController::class, 'approved'])->name('events.ok');


// =========================
// GANTI TPS / RELOKASI
// =========================
Route::get('/ganti-tps', [RelokasiTPSController::class, 'form'])->name('relokasi.form');
Route::post('/ganti-tps/submit', [RelokasiTPSController::class, 'submit'])->name('relokasi.submit');
Route::get('/terimakasih', fn () => view('terimakasih'))->name('terimakasih');


// =========================
// FORGOT PASSWORD (Dummy OTP)
// =========================
Route::get('/forgot-password', [UserController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [UserController::class, 'sendForgotOtp'])->name('password.send.otp');

Route::get('/verify-otp', [UserController::class, 'showVerifyOtpForm'])->name('password.verify.otp');
Route::post('/verify-otp', [UserController::class, 'verifyOtp'])->name('password.verify');

Route::get('/reset-password', [UserController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [UserController::class, 'saveNewPassword'])->name('password.reset.post');


// =========================
// PROFILE (sesuai UML)
// =========================
Route::get('/profile', [UserController::class, 'showProfilePage'])->name('profile');

Route::get('/profile/edit', [UserController::class, 'showEditPage'])->name('profile.edit');
Route::post('/profile/edit', [UserController::class, 'storeEditProfile'])->name('profile.edit.post');

Route::get('/profile/confirm-password', [UserController::class, 'showPasswordPage'])->name('profile.confirm');
Route::post('/profile/confirm-password', [UserController::class, 'confirmEditProfile'])->name('profile.confirm.post');

Route::get('/profile/photo', [UserController::class, 'showUploadPhotoPage'])->name('profile.photo');
Route::post('/profile/photo', [UserController::class, 'updateUserData'])->name('profile.photo.post');

// Kamera khusus foto profil
Route::get('/camera-profile', fn () => view('camera-profile'))->name('camera.profile');


// =========================
// MAPS & FOTO TPS
// =========================
Route::get('/maps', [TPSController::class, 'renderStaticMaps']);
Route::get('/maps/search-tps', [TPSController::class, 'checkTPS']);
Route::get('/maps/tps-foto/{id}', [FotoController::class, 'getFotoByTPS']);


// =========================
// UTIL
// =========================
Route::get('/db-check', function () {
    try {
        \DB::select('SELECT 1 as ok');
        return 'DB OK';
    } catch (\Throwable $e) {
        return 'DB FAIL: '.$e->getMessage();
    }
});
