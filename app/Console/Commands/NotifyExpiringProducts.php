<?php

namespace App\Console\Commands;

use App\Services\ExpiryAlertService;
use Illuminate\Console\Command;

class NotifyExpiringProducts extends Command
{
    protected $signature = 'products:notify-expiring {--days=30 : Days before expiration to alert}';

    protected $description = 'Send an email alert to admins for products expiring within 30 days';

    public function handle(ExpiryAlertService $service): int
    {
        $days = (int) $this->option('days');
        $count = $service->sendEmailAlert($days);

        if ($count === 0) {
            $this->info("No products expiring within {$days} days.");
        } else {
            $this->info("Sent expiry alert email for {$count} product(s).");
        }

        return self::SUCCESS;
    }
}
