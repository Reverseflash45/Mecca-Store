<?php

namespace App\Modules\Notification\Infrastructure;

use App\Modules\Notification\Contracts\EmailPort;
use App\Modules\Notification\Domain\EmailMessage;
use App\Modules\Notification\Domain\NotificationDelivery;
use App\Modules\Order\Domain\Order;
use App\Support\ProviderException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\URL;

/**
 * Mengirim email peristiwa order utama (FR-021) sekali per event_id.
 *
 * Membaca order hanya untuk isi email; tidak mengubah status order.
 */
final class OrderEmailNotifier
{
    private const SUBJECTS = [
        'order.placed' => 'Order %s diterima',
        'order.paid' => 'Pembayaran order %s diterima',
        'order.cancelled' => 'Order %s dibatalkan',
    ];

    public function __construct(private readonly EmailPort $email) {}

    public function notify(string $eventId, int $orderId, string $template): void
    {
        if (NotificationDelivery::query()->where('event_id', $eventId)->where('status', 'sent')->exists()) {
            return;
        }

        $order = Order::query()->with('items')->find($orderId);

        if ($order === null) {
            return;
        }

        try {
            $delivery = NotificationDelivery::query()->firstOrCreate(
                ['event_id' => $eventId],
                ['template' => $template, 'object_type' => 'order', 'object_id' => $order->order_number, 'status' => 'pending'],
            );
        } catch (UniqueConstraintViolationException) {
            return;
        }

        if ($delivery->status === 'sent') {
            return;
        }

        try {
            $messageId = $this->email->send(new EmailMessage(
                to: $order->customer_email,
                template: $template,
                data: $this->data($order, $template),
                idempotencyKey: $eventId,
            ));
        } catch (ProviderException $e) {
            $delivery->update(['status' => 'failed', 'error_code' => $e->errorCode]);

            if ($e->retryable) {
                throw $e;
            }

            return;
        }

        $delivery->update(['status' => 'sent', 'message_id' => $messageId, 'error_code' => null]);
    }

    /**
     * @return array<string, mixed>
     */
    private function data(Order $order, string $template): array
    {
        return [
            'subject' => sprintf(self::SUBJECTS[$template] ?? 'Order %s', $order->order_number),
            'customerName' => $order->customer_name,
            'orderNumber' => $order->order_number,
            'invoiceNumber' => $order->invoice_number,
            'statusLabel' => $order->status->label(),
            'total' => 'Rp'.number_format($order->total, 0, ',', '.'),
            'expiresAt' => $order->expires_at?->setTimezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H.i'),
            'items' => $order->items->map(fn ($item) => [
                'name' => $item->product_name,
                'variant' => $item->variant_label,
                'quantity' => $item->quantity,
            ])->all(),
            'url' => $order->customer_id !== null
                ? route('orders.show', $order)
                : URL::signedRoute('orders.confirmation', $order, now()->addDays(30)),
        ];
    }
}
