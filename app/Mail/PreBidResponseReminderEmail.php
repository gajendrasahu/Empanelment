<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PreBidResponseReminderEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $eoi;
    
    public function __construct($eoi)
    {
        $this->eoi = $eoi;
    }

    public function build()
    {
		return	$this->subject('Pending Response to Pre-Bid Queries for EoI – '.$this->eoi->eoinumber)
				->view('emails.prebidresponsereminder')
				->with([
					'data'			=>	$this->eoi,
				]);
    }
}