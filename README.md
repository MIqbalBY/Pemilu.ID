# 🗳️ Pemilu.ID

Aplikasi digital berbasis web yang dirancang untuk meningkatkan efisiensi, keamanan, dan transparansi proses pemilu di Indonesia. **Pemilu.ID** menggantikan surat undangan fisik dengan sistem undangan elektronik, verifikasi identitas digital, dan pengaturan lokasi TPS yang fleksibel serta mudah digunakan.

---

## 📘 1. Overall Description

### 1.1 Product Description

#### 1.1.1 Latar Belakang
Proses pemilu di Indonesia masih mengandalkan surat undangan fisik sebagai bukti memilih di Tempat Pemungutan Suara (TPS). Hal ini sering menimbulkan masalah seperti:
- Undangan hilang atau rusak  
- Perbedaan alamat KTP dan domisili  
- Perpindahan lokasi TPS yang sulit dilakukan secara manual  

Selain itu, sistem verifikasi dan pelaporan masalah di TPS masih belum efisien.

#### 1.1.2 Tujuan
Pemilu.ID dikembangkan sebagai **aplikasi digital** untuk menggantikan undangan fisik menjadi undangan elektronik.  
Aplikasi ini mempermudah proses **verifikasi identitas pemilih**, serta memungkinkan pengaturan lokasi TPS secara fleksibel sehingga pemilu berjalan lebih **praktis, aman, dan efisien.**

#### 1.1.3 Manfaat
Pemilu.ID diharapkan dapat meningkatkan **transparansi**, **partisipasi**, dan **kepercayaan publik** terhadap proses pemilu dengan menghadirkan sistem yang inklusif, fleksibel, dan responsif terhadap kebutuhan pemilih dan panitia.

---

### 1.2 Product Features

| **Fitur** | **Deskripsi** |
|------------|----------------|
| **Register** | Pendaftaran akun menggunakan NIK, email, dan foto KTP. Verifikasi dilakukan melalui OTP untuk memastikan keaslian data pemilih. |
| **Log In** | Akses menggunakan NIK dan OTP/email. Mendukung autentikasi tambahan (opsional biometrik). |
| **Lupa Password** | Reset password dengan OTP yang dikirim ke email. |
| **Profile** | Halaman profil berisi data pengguna (nama, NIK, email). Dapat mengubah data pribadi dan username. |
| **Inbox** | Menyimpan undangan digital & notifikasi pemilu. Dilengkapi QR Code untuk verifikasi di TPS. |
| **Ganti Lokasi TPS** | Pengajuan perubahan lokasi TPS dengan status pengajuan ditampilkan real-time. |
| **Scan (Verifikasi QR Code)** | Verifikasi undangan digital melalui QR Code langsung di aplikasi. |

---

## ⚙️ 1.3 High-Level Functional Requirements

### 1.3.1 Akun dan Autentikasi

#### Daftar
- Sistem memungkinkan pengguna melakukan pendaftaran akun menggunakan **NIK, Nama Lengkap, Email, Password**, serta **unggahan atau pengambilan foto KTP.**  
- Sistem menampilkan **panduan pengambilan foto KTP** dari kamera atau galeri perangkat.  
- Sistem melakukan proses **Upload/Ambil Foto KTP** sebagai bagian dari pendaftaran.  
- Sistem mengirimkan **kode OTP** ke email pengguna untuk verifikasi.  
- Tombol *Lanjut* baru aktif jika seluruh field wajib terisi dengan format valid.  
- Setelah OTP diverifikasi, pengguna diarahkan ke **Home Main Page.**

#### Masuk
- Sistem memungkinkan pengguna masuk menggunakan **NIK atau Email dan Password.**  
- Menyediakan tautan **“Lupa Password”** sebagai opsi pemulihan akun.  
- Setelah kredensial valid, sistem mengarahkan pengguna ke **Home Main Page.**

#### Lupa Password
- Menyediakan proses **pemulihan kata sandi** melalui halaman Login.  
- Sistem mengirimkan **kode OTP** ke email pengguna untuk verifikasi.  
- Menampilkan form **Password Baru** dan **Konfirmasi Password.**  
- Setelah berhasil, pengguna diarahkan ke halaman Login.

#### Verifikasi OTP
- Sistem mengirimkan dan memvalidasi **kode OTP** yang dikirim ke email pengguna.  
- Jika OTP benar → lanjut ke **Home Main Page.**  
- Jika OTP salah atau kadaluwarsa → tampilkan pesan kesalahan dan opsi kirim ulang OTP.

---

### 1.3.2 Beranda Utama (Home Main Page)
- Menampilkan **halaman utama (Dashboard)** sebagai pusat akses setelah login/register.  
- Menyediakan tombol/menu ke fitur: **Inbox**, **Profil Pengguna**, **Ganti Lokasi TPS**, dan **Verifikasi Kode QR.**  
- Halaman ini tampil setelah **Verifikasi OTP sukses.**

---

### 1.3.3 Inbox & Undangan Digital

#### Inbox
- Menampilkan **daftar pesan dan undangan digital** dari penyelenggara (misalnya KPU).  
- Menandai pesan yang belum dibaca dengan **indikator visual (badge).**  
- Menampilkan **jumlah pesan baru** di ikon notifikasi.  
- Pengguna dapat membuka pesan untuk melihat **Detail Acara.**

#### Detail Acara
- Menampilkan **judul acara, jadwal, lokasi TPS, dan pratinjau surat undangan digital.**  
- Pengguna dapat memperbesar tampilan (zoom).  
- Tombol **“Scan Sekarang”** mengarahkan ke fitur **Verifikasi Kode QR.**

---

### 1.3.4 Verifikasi Kode QR
- Menampilkan **daftar kegiatan pemilu aktif** (misal: Pemilu 2025, Pilkada 2025).  
- Sebelum pemindaian, sistem menampilkan **popup konfirmasi password** sebagai langkah keamanan tambahan.  
- Menyediakan **pemindai QR Code** untuk membaca undangan digital.  
- Menampilkan **indikator loading** selama proses verifikasi.  
- Jika valid → tampilkan status *“Silakan lanjut proses pemilihan.”*  
- Jika tidak valid → tampilkan pesan kesalahan.

---

### 1.3.5 Ganti Lokasi TPS
- Pengguna dapat membuka menu **Ganti Lokasi TPS** dari Home Page.  
- Menampilkan **peta interaktif dan daftar TPS tujuan.**  
- Pengguna mengisi form berisi **Lokasi Awal, Lokasi Tujuan, Alasan, dan Dokumen Pendukung.**  
- Setelah menekan **Kirim**, sistem menampilkan halaman **“Terima Kasih.”**  
- Sistem mengirimkan **notifikasi status relokasi** ke Inbox (Disetujui/Ditolak).

---

### 1.3.6 Profile

#### Tampilan Profil
- Menampilkan **foto profil, nama lengkap, email, dan NIK pengguna.**  
- Menyediakan tombol **Edit Profil** dan **Logout.**

#### Edit Profil
- Pengguna dapat mengubah **Username, Email, atau Foto Profil.**  
- Menampilkan **popup konfirmasi password** sebelum menyimpan perubahan.  
- Setelah disimpan, sistem memperbarui tampilan profil.

#### Upload/Ambil Foto Profil
- Menyediakan opsi **mengambil atau mengunggah foto profil** dari kamera atau galeri.  
- Menampilkan **preview foto** sebelum disimpan.

#### Logout
- Menyediakan fitur untuk **keluar dari sesi akun aktif.**  
- Setelah logout, pengguna diarahkan ke halaman awal aplikasi.

---

## 🛠️ Tech Stack
- **Frontend:** Flutter / HTML + Bootstrap 5  
- **Backend:** Laravel  
- **Database:** MySQL  
- **OTP Verification:** Email (SMTP)  
- **Version Control:** Git & GitHub  

---

## 👥 Prepared by

**Kelompok 13 PPPL B**

- Muhammad Iqbal Baiduri Yamani (5026221103)  
- Alexander Satryo Pinandhito (5026221135)  
- Kellan Matthew Gulardi S. (5026231028)  
- Kayla Putri Maharani (5026231158)  
- Azrul Afif Syafaturahman (5026231166)
