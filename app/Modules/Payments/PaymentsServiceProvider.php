<?php

namespace App\Modules\Payments;

use App\Modules\ModuleServiceProvider;

final class PaymentsServiceProvider extends ModuleServiceProvider
{
    protected function moduleAlias(): string
    {
        return 'payments';
    }
}
