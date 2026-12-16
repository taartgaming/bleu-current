<?php

namespace App\Mail;

use App\Models\Partner;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewPartnerRequest extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Partner $partner)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New partners request: ' . $this->partner->company,
            replyTo: [new Address($this->partner->email, $this->partner->contact_name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.new-partner-request');
    }
}
