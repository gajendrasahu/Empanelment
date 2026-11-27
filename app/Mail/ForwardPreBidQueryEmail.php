<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ForwardPreBidQueryEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $eoi;
	public $vendors;
    
    public function __construct($eoi,$vendors)
    {
        $this->eoi 		= 	$eoi;
		$this->vendors 	= 	$vendors;
    }

    public function build()
    {
		return	$this->subject('Response to Pre-Bid Queries – '.$this->eoi->eoinumber)
				->view('emails.forwardPreBidQuery')
				->with([
					'data'		=>	$this->eoi,
					'vendors'	=>	$this->vendors,
				]);
    }
}