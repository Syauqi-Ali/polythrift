<?php

namespace App\Modules\Orders\Events;

use App\Models\TransactionOrder;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public TransactionOrder $transaction)
    {
    }
}
