<?php

namespace App\Console\Commands;

use App\Services\PosDailySalesReportService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SendDailyPosSalesReport extends Command
{
    protected $signature = 'pos:email-daily-sales {--date= : Specific YYYY-MM-DD date to send} {--force : Re-send even if already sent}';

    protected $description = 'Email end-of-day POS sales (one by one) to store admins';

    public function handle(PosDailySalesReportService $service): int
    {
        $dateOption = trim((string) $this->option('date'));
        $force = (bool) $this->option('force');

        if ($dateOption !== '') {
            $report = $service->sendReportForDate($dateOption, $force);
            if ($report) {
                $this->info("Sent daily POS sales report for {$dateOption} ({$report->bills_count} bills, Rs. {$report->total_sales}).");
            } else {
                $this->info("No report sent for {$dateOption} (either empty or already sent).");
            }

            return self::SUCCESS;
        }

        // Send any completed prior days first, plus today's report when run at end-of-day.
        $pending = $service->dispatchPendingCompletedDays();
        $todayReport = $service->sendReportForDate(Carbon::today(), $force);

        $this->info("Completed prior days sent: {$pending}. Today report sent: " . ($todayReport ? 'yes' : 'no') . '.');

        return self::SUCCESS;
    }
}
