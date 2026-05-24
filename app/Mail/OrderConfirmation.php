<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Order; // Nhớ thêm dòng này

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $order; // Biến chứa thông tin đơn hàng để truyền qua View

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Xác nhận đơn hàng #' . $this->order->ma_don_hang,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'client.emails.order_confirmation', 
        );
    }

    public function attachments(): array
    {
        return [];
    }
}