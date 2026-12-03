<?php

namespace App\Modules\Notification\Listeners;

use App\Modules\Notification\Infrastructure\OrderEmailNotifier;
use App\Modules\Order\Domain\Events\OrderCancelled;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SendOrderCancelledEmail implements ShouldQueue
{
    public int $tries = 3;

    public function __construct(private readonly OrderEmailNotifier $notifier) {}

    public function handle(OrderCancelled $event): void
    {
        $this->notifier->notify($event->eventId, $event->orderId, 'order.cancelled');
    }
}
