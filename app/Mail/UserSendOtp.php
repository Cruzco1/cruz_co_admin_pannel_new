<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserSendOtp extends Mailable
{
    use Queueable, SerializesModels;

    protected $otp;
    protected $email;
    
    public function __construct($otp , $email)
    {
        $this->otp = $otp;
        $this->email = $email;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Verify Otp',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.user_otp_send',
            with: [
                'otp' => $this->otp,
                'email' => $this->email,
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
