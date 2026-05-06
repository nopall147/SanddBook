<?php

namespace App\Mail;

use App\Models\RestaurantOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf; // Import PDF Facade

class RestaurantReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(RestaurantOrder $order)
    {
        $this->order = $order->load(['details.menu', 'hotel', 'guest']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Struk & Invoice Pesanan Restoran - ' . $this->order->order_id_midtrans,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.restaurant_receipt', // Tampilan isi email
        );
    }

    public function attachments(): array
    {
        // Generate PDF secara langsung di memory
        $pdf = Pdf::loadView('emails.restaurant_pdf', ['order' => $this->order]);

        return [
            Attachment::fromData(fn () => $pdf->output(), 'Struk-' . $this->order->order_id_midtrans . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}