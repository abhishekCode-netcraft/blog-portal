<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ListingLimitExceeded extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $listingCount;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $listingCount)
    {
        $this->user = $user;
        $this->listingCount = $listingCount;
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->subject('Listing Limit Exceeded')
            ->view('emails.listing-limit-exceeded');
    }
}
