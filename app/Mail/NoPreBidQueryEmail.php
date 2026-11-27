<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NoPreBidQueryEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $eoi;
    
    public function __construct($eoi)
    {
        $this->eoi 		= 	$eoi;
    }

    public function build()
    {
		return	$this->subject('No Pre-Bid Queries Received for EoI No. '.$this->eoi->eoinumber)
				->view('emails.noPreBidQuery')
				->with([
					'data'		=>	$this->eoi,
				]);
    }
}

?>