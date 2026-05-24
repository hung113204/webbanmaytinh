<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountVerification extends Mailable
{
    use Queueable, SerializesModels;

    public $otp; 

    public function __construct($otp)
    {
        $this->otp = $otp; // Gán giá trị
    }

    public function build()
    {
        return $this->subject('Mã xác thực tài khoản LaptopTF')
                    ->view('client.auth.emails.activation');
    }
}