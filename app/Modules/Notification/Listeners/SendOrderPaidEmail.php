<?php

namespace App\Modules\Notification\Listeners;

use App\Modules\Notification\Infrastructure\OrderEmailNotifier;
use App\Modules\Payment\Domain\Events\PaymentPaid;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SendOrderPaidEmail implements ShouldQueue
{
    public int $tries = 3;

    public function __construct(private readonly OrderEmailNotifier $notifier) {}

    public function handle(PaymentPaid $event): void
    {
        $this->notifier->notify($event->eventId, $event->orderId, 'order.paid');
    }
}
