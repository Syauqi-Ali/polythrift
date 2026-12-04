<?php

namespace App\Modules\Orders\Listeners;

use App\Modules\Orders\Events\OrderCompleted;
use App\Modules\Orders\Services\RevenueSharingService;

class ProcessRevenueSharing
{
    public function __construct(protected RevenueSharingService $revenueSharingService)
    {
    }

    public function handle(OrderCompleted $event): void
    {
        $this->revenueSharingService->process($event->transaction);
    }
}
