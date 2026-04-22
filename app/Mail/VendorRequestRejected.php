<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\VendorRequest;

class VendorRequestRejected extends Mailable
{
    use Queueable, SerializesModels;

    public VendorRequest $vendorRequest;

    /**
     * Create a new message instance.
     */
    public function __construct(VendorRequest $vendorRequest)
    {
        $this->vendorRequest = $vendorRequest;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Vendor Request Update - ElectroMart',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.vendor-rejected',
            with: [
                'vendorRequest' => $this->vendorRequest,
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
