<?php

//namespace App\Mail;
//
//
//use Illuminate\Bus\Queueable;
//use Illuminate\Contracts\Queue\ShouldQueue;
//use Illuminate\Mail\Mailable;
//use Illuminate\Mail\Mailables\Attachment;
//use Illuminate\Mail\Mailables\Content;
//use Illuminate\Mail\Mailables\Envelope;
//use Illuminate\Queue\SerializesModels;
//
//class ContactMessage extends Mailable
//{
//    use Queueable, SerializesModels;
//
//    public $contact;
//
//    public function __construct($contact)
//    {
//        $this->contact = $contact;
//    }
//
//    public function envelope(): Envelope
//    {
//        return new Envelope(
//            subject: 'BlueCurrent-Confirmation of your contact Message',
//        );
//    }
//
//    public function content(): Content
//    {
//        return new Content(
//            view: 'mail.contact-message',
//            with: [
//                'name' => $this->contact->name,
//                'email' => $this->contact->email,
//                'subject' => $this->contact->subject,
//                'contactMessage' => $this->contact->message,
//            ],
//        );
//    }
//
//    /**
//     * Get the attachments for the message.
//     *
//     * @return array<int, Attachment>
//     */
//    public function attachments(): array
//    {
//        return [];
//    }
//}
