<?php

namespace App\Mail;

use App\Models\Partner;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartnerRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Partner $partner)
    {
    }

    public function envelope(): Envelope
    {
        $team = config('mail.partner_team_address');

        return new Envelope(
            subject: 'Thanks for reaching out to Blue Current',
            replyTo: $team ? [new Address($team, 'Blue Current')] : [],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.partner-request-received');
    }
}
