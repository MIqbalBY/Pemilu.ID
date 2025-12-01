<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendOtpMail;
use App\Mail\SendOtpRegister;


class UserController extends Controller
{
    // ================================
    // AUTH: SIGNIN & LOGOUT
    // ================================
    public function showSignin()
    {
        return view('signin');
    }

    public function loginProcess(Request $req)
    {
        $req->validate([
            'NIK'      => 'required|numeric',
            'Email'    => 'required|email',
            'Password' => 'required'
        ]);

        $user = User::where('NIK', $req->NIK)->first();

        if (!$user) {
            return back()->with('error', 'Anda belum memiliki akun.');
        }

        if ($user->Status_Akun != 1) {
            return back()->with('error', 'Akun Anda belum aktif.');
        }

        if ($user->Email !== $req->Email || !Hash::check($req->Password, $user->Password)) {
            return back()->with('error', 'Email atau password Anda salah.');
        }
        session([
            'isLogin'       => true,
            'NIK'           => $user->NIK,
            'Nama_Lengkap'  => $user->Nama_Lengkap,
            'Email'         => $user->Email,
            'Foto_Profil'   => $user->Foto_Profil,
            'Foto_KTP'      => $user->Foto_KTP
        ]);

        // login juga ke Auth supaya Auth::user() bisa dipakai
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Berhasil masuk.');
    }
   // ================================
    // Register Azrul Afif
    // ================================
public function registerProcess(Request $req)
{
    $req->validate([
        'NIK'          => 'required|numeric',
        'Nama_Lengkap' => 'required|string|max:100',
        'Email'        => 'required|email',
        'Password'     => 'required|min:6',
    ]);

    // Ambil foto KTP dari session upload
    $fotoKTP = session('ktp_temp');

    if (!$fotoKTP) {
        return back()->with('error', 'Silakan upload foto KTP terlebih dahulu.');
    }
    // Simpan user
    $user = new User();
    $user->NIK          = $req->NIK;
    $user->Nama_Lengkap = $req->Nama_Lengkap;
    $user->Email        = $req->Email;
    $user->Password     = Hash::make($req->Password);
    $user->Foto_KTP     = $fotoKTP;

    $user->Kode_OTP = $otp;
    $user->Foto_Profil = '/img/default-profile.png';
    $user->Status_Akun  = 0;
    $user->save();

    // ⬅️ Kirim email OTP
    $otp = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
    Mail::to($user->Email)->send(new SendOtpRegister($otp));

    session()->forget('ktp_temp');

    return redirect()->route('signin')->with('success', 'Berhasil daftar! Silakan cek email untuk OTP.');
}

    public function logout()
    {
        Session::flush();
        Auth::logout();
        return redirect()->route('signin');
    }

    // =========================================================
    // LUPA PASSWORD (DIPERBAIKI: SUPPORT MODAL AJAX & DATABASE)
    // =========================================================

    // 1. View Halaman (Opsional, jika diakses via URL)
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // 2. KIRIM OTP
    public function sendForgotOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // 1. Cari User (Penerima)
        $user = User::where('Email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak terdaftar.');
        }

        // 2. Generate Angka Acak 4 Digit
        $otpAsli = rand(1000, 9999);

        // 3. Kirim Email Sungguhan
        try {
            // Mail::to(PENERIMA) -> send(new CLASS_MAIL(DATA_OTP));
            Mail::to($user->Email)->send(new SendOtpMail($otpAsli));
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        // 4. Simpan OTP Asli ke Session (Bukan lagi)
        session([
            'email_for_otp' => $user->Email,
            'dummy_otp'     => $otpAsli // Simpan angka acak tadi
        ]);

        // 5. Redirect ke halaman 4 kotak
        return redirect()->route('password.verify.otp');
    }

    // 3. VERIFIKASI OTP
    public function verifyOtp(Request $request)
    {
        // Validasi 4 Digit
        $request->validate(['otp' => 'required|numeric|digits:4']);

        $email    = session('email_for_otp');
        $dummyOtp = session('dummy_otp');

        if (!$email || !$dummyOtp || $request->otp != $dummyOtp) {
            return back()->with('error', 'Kode OTP salah.');
        }

        // Sukses
        session()->forget(['email_for_otp', 'dummy_otp']);
        session(['email_for_reset' => $email]);

        // FIX: Redirect ke halaman Reset Password
        return redirect()->route('password.reset');
    }

    // 4. Form Reset Password
    public function showResetPasswordForm()
    {
        // Cek tiket session
        if (!session('email_for_reset')) {
            return redirect()->route('signin')->with('error', 'Sesi habis, silakan ulangi proses.');
        }
        return view('auth.reset-password');
    }

    // 5. SIMPAN PASSWORD BARU (UPDATE DATABASE ASLI)
    public function saveNewPassword(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        // 2. Ambil Email dari Session
        $email = session('email_for_reset');

        if (!$email) {
            return redirect()->route('signin')->with('error', 'Sesi habis. Silakan ulangi proses.');
        }

        // 3. Cari User
        $user = User::where('Email', $email)->first();

        if ($user) {
            // 4. Update Password (Enkripsi)
            // Pastikan di Model User.php sudah ada: public $timestamps = false;
            $user->Password = Hash::make($request->password);
            $user->save();

            // 5. Bersihkan session
            session()->forget('email_for_reset');

            // 6. Redirect ke Login
            return redirect()->route('signin')->with('success', 'Password berhasil diubah! Silakan login.');
        }

        return back()->with('error', 'Terjadi kesalahan sistem.');
    }

    // ================================
    // PROFILE VIEW (PROFILE PAGE FIGMA)
    // ================================
    public function showProfilePage()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('signin')->with('error', 'Silakan login terlebih dahulu.');
        }

        return view('profile', compact('user'));
    }

    // ================================
    // EDIT PROFILE (USERNAME + EMAIL)
    // ================================
    public function showEditPage()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('signin');
        }

        return view('edit-profile', compact('user'));
    }

    // simpan data baru ke session dulu, belum ke DB
    public function storeEditProfile(Request $req)
    {
        $req->validate([
            'Nama_Lengkap' => 'required|string|max:100',
            'Email'        => 'required|email',
        ]);

        session([
            'new_name'  => $req->Nama_Lengkap,
            'new_email' => $req->Email,
        ]);

        // sesuai sequence diagram: setelah klik Simpan → isi password
        return redirect()->route('profile.confirm');
    }

    // ================================
    // KONFIRMASI PASSWORD
    // ================================
    public function showPasswordPage()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('signin');
        }

        // kalau belum ada draft perubahan, balik ke edit
        if (!session()->has('new_name') && !session()->has('new_email')) {
            return redirect()->route('profile.edit');
        }

        return view('confirm-password');
    }

    public function confirmEditProfile(Request $req)
    {
        $req->validate([
            'Password' => 'required'
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('signin');
        }

        // cek password lama
        if (!Hash::check($req->Password, $user->Password)) {
            return back()->withErrors(['Password' => 'Password yang Anda masukkan salah.']);
        }

        // ambil data baru dari session
        $newName  = session('new_name');
        $newEmail = session('new_email');

        if ($newName)  {
            $user->Nama_Lengkap = $newName;
        }
        if ($newEmail) {
            $user->Email = $newEmail;
        }

        $user->save();

        // update juga data di session login
        session([
            'Nama_Lengkap' => $user->Nama_Lengkap,
            'Email'        => $user->Email,
        ]);

        // bersihkan session sementara
        session()->forget(['new_name', 'new_email']);

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui!');
    }

    // ================================
    // UPLOAD / AMBIL FOTO PROFIL
    // ================================
    public function showUploadPhotoPage()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('signin');
        }

        // PENTING: pakai view BARU untuk foto profil
        return view('upload-foto-profil', compact('user'));
    }


    public function updateUserData(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('signin')->with('error', 'Silakan login terlebih dahulu.');
        }

        // ================
        // 1. UPLOAD FILE BIASA
        // ================
        if ($request->hasFile('photo')) {

            $request->validate([
                'photo' => 'image|mimes:jpeg,png,jpg|max:2048',
            ]);

            // hapus file lama di MinIO jika ada
            if ($user->Foto_Profil) {
                Storage::disk('minio')->delete($user->Foto_Profil);
            }

            // upload ke MinIO
            $path = $request->file('photo')->store('profile-photos', 'minio');

            // generate URL publik
            $url = Storage::disk('minio')->url($path);

            // simpan ke DB & session
            $user->Foto_Profil = $url;
            $user->save();

            session(['Foto_Profil' => $url]);


        // ================
        // 2. UPLOAD FOTO KAMERA (BASE64) Kellan
        // ================
        } elseif ($request->filled('photo_data')) {

            $dataUri = $request->input('photo_data');

            if (strpos($dataUri, 'base64,') === false) {
                return back()->with('error', 'Data foto dari kamera tidak valid.');
            }

            [$meta, $content] = explode('base64,', $dataUri);

            // tentukan ekstensi
            $extension = 'png';
            if (str_contains($meta, 'image/jpeg')) $extension = 'jpg';

            $imageData = base64_decode($content);

            if ($imageData === false) {
                return back()->with('error', 'Gagal membaca data foto dari kamera.');
            }

            // hapus file lama jika ada
            if ($user->Foto_Profil) {
                Storage::disk('minio')->delete($user->Foto_Profil);
            }

            // buat nama file
            $fileName = 'profile-photos/' . uniqid('cam_', true) . '.' . $extension;

            // upload ke MinIO
            Storage::disk('minio')->put($fileName, $imageData);

            // generate URL
            $url = Storage::disk('minio')->url($fileName);

            // simpan ke DB & session
            $user->Foto_Profil = $url;
            $user->save();

            session(['Foto_Profil' => $url]);


        } else {
            return back()->with('error', 'Tidak ada foto yang dikirim.');
        }

        return redirect()->route('profile')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function uploadKTPStore(Request $request)
    {
        $request->validate([
            'ktpFile' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('ktpFile')->store('ktp-uploads', 'minio');
        $url  = Storage::disk('minio')->url($path);

        session(['ktp_temp' => $url]);

        return redirect('/register')->with('success', 'Foto KTP berhasil diupload.');
    }

    public function showVerifyOtpForm()
    {
        return view('auth.verify-otp');
    }

}
