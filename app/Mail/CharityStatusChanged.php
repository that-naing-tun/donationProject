<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CharityStatusChanged extends Mailable
{
    use Queueable, SerializesModels;
    public $charity;
    /**
     * Create a new message instance.
     */
    public function __construct($charity)
    {
        $this->charity = $charity;
    }

    public function build()
    {
        return $this->subject('Your Charity Status Has Changed')
            ->view('emails.charity-status-changed');
    }

}
