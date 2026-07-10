<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Voucher;
use App\Models\User;

class VoucherEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $voucher;
    public $user;
    public $subject;
    public $message;

    /**
     * Create a new message instance.
     */
    public function __construct(Voucher $voucher, User $user, string $subject, string $message)
    {
        $this->voucher = $voucher;
        $this->user = $user;
        $this->subject = $subject;
        $this->message = $message;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.voucher',
            with: [
                'voucher' => $this->voucher,
                'user' => $this->user,
                'customMessage' => $this->message,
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
