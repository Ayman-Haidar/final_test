<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use Illuminate\Console\Command;

class CancelExpiredOrders extends Command
{
    protected $signature = 'app:cancel-expired-orders';

    protected $description = 'Cancel pending orders older than 30 minutes';

    public function handle(OrderService $service): void
    {
        $service->cancelExpired();

        $this->info('Expired orders cancelled.');
    }
}
