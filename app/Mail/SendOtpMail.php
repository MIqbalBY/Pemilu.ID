<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp; // Variabel untuk menyimpan angka OTP

    // 1. Terima angka OTP saat class dipanggil
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    // 2. Hubungkan dengan tampilan (view) email
    public function build()
    {
        return $this->subject('Kode Verifikasi OTP - Pemilu.ID') // Subjek Email
                    ->view('emails.otp_template'); // Nama file view (akan dibuat di Tahap 4)
    }
}