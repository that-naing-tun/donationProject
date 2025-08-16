<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CampaignStatusChanged extends Mailable
{
    use Queueable, SerializesModels;
    public $campaign;
    /**
     * Create a new message instance.
     */
    public function __construct($campaign)
    {
        $this->campaign = $campaign;
    }

    public function build()
    {
        return $this->subject('Your Campaign Status Has Changed')
            ->markdown('emails.status-changed');
    }

}
