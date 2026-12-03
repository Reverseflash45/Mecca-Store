<?php

namespace App\Modules\Notification\Listeners;

use App\Modules\Notification\Infrastructure\OrderEmailNotifier;
use App\Modules\Order\Domain\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;

final class SendOrderPlacedEmail implements ShouldQueue
{
    public int $tries = 3;

    public function __construct(private readonly OrderEmailNotifier $notifier) {}

    public function handle(OrderPlaced $event): void
    {
        $this->notifier->notify($event->eventId, $event->orderId, 'order.placed');
    }
}
