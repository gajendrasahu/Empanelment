<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendEoIVerificationOTPMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
	public $departmentname;

    public function __construct($otp,$departmentname)
    {
        $this->otp 				=	$otp;
		$this->departmentname	=	$departmentname;
    }

    public function build()
    {
        return $this->subject('One-Time Password (OTP) for Submission of Terms of Reference (TOR).')
                    ->view('emails.sendeoiverificationotp')
					->with([
						'otp'				=>	$this->otp,
						'departmentname'	=>	$this->departmentname
					]);
    }	
}

