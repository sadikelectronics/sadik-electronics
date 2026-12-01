<?php

namespace App\Mail;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Statuses that send an email to the customer. */
    public static function notifies(): array
    {
        return [
            OrderStatus::Confirmed,
            OrderStatus::InDelivery,
            OrderStatus::InDeliveryPathao,
            OrderStatus::Delivered,
            OrderStatus::Cancelled,
        ];
    }

    public function __construct(public Order $order, public OrderStatus $status)
    {
    }

    private function copy(): array
    {
        $code = $this->order->code;

        return match ($this->status) {
            OrderStatus::Confirmed => [
                'subject' => "Order {$code} is confirmed",
                'title' => 'Your order is confirmed',
                'text' => 'Our team has confirmed your order and will prepare it for delivery shortly.',
            ],
            OrderStatus::InDelivery => [
                'subject' => "Order {$code} is on its way",
                'title' => 'Your order is on its way',
                'text' => 'Your order has been handed over for delivery. Please keep your phone nearby so the delivery team can reach you.',
            ],
            OrderStatus::InDeliveryPathao => [
                'subject' => "Order {$code} is on its way",
                'title' => 'Your order is on its way',
                'text' => 'Your order is being delivered by Pathao. Please keep your phone nearby so the rider can reach you.',
            ],
            OrderStatus::Delivered => [
                'subject' => "Order {$code} was delivered",
                'title' => 'Your order has been delivered',
                'text' => 'Thank you for shopping with us! We would love to hear what you think of your products.',
            ],
            OrderStatus::Cancelled => [
                'subject' => "Order {$code} was cancelled",
                'title' => 'Your order has been cancelled',
                'text' => 'Your order has been cancelled. If you did not ask for this, please contact us and we will help you.',
            ],
            default => [
                'subject' => "Update on your order {$code}",
                'title' => $this->status->getLabel(),
                'text' => 'There is an update on your order.',
            ],
        };
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->copy()['subject']);
    }

    public function content(): Content
    {
        $this->order->loadMissing(['items', 'customer']);

        return new Content(
            view: 'emails.order-status',
            with: ['copy' => $this->copy(), 'status' => $this->status],
        );
    }
}
