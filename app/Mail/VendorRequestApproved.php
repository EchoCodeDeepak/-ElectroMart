<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\VendorRequest;
use App\Models\User;

class VendorRequestApproved extends Mailable
{
    use Queueable, SerializesModels;

    public VendorRequest $vendorRequest;
    public User $user;
    public ?string $password;

    /**
     * Create a new message instance.
     */
    public function __construct(VendorRequest $vendorRequest, User $user, ?string $password = null)
    {
        $this->vendorRequest = $vendorRequest;
        $this->user = $user;
        $this->password = $password;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Congratulations! Your Vendor Request Has Been Approved - ElectroMart',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.vendor-approved',
            with: [
                'vendorRequest' => $this->vendorRequest,
                'user' => $this->user,
                'password' => $this->password,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
