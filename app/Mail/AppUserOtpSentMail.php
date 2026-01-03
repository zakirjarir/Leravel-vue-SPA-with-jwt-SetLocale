<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppUserOtpSentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $otp;
    public $expiryTime;
    public $purpose;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $otp, $expiryTime = '10 minutes', $purpose = 'verification')
    {
        $this->user = $user;
        $this->otp = $otp;
        $this->expiryTime = $expiryTime;
        $this->purpose = $purpose;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->purpose) {
            'login' => '🔐 Login Verification Code for HisabPOS Mobile App',
            'registration' => '📱 Welcome to HisabPOS - Verify Your Account',
            'password_reset' => '🔄 Password Reset Verification Code',
            default => '🔐 Your HisabPOS Verification Code'
        };

        return new Envelope(
            subject: $subject . ' (Valid for ' . $this->expiryTime . ')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        return new Content(
            view: 'emails.app-user-otp-sent',
            with: [
                'user' => $this->user,
                'otp' => $this->otp,
                'expiryTime' => $this->expiryTime,
                'purpose' => $this->purpose,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
