<?php

namespace App\Services;

use App\Mail\PosDailySalesMail;
use App\Models\PosBill;
use App\Models\PosDailySalesReport;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PosDailySalesReportService
{
    public function sendReportForDate(Carbon|string $date, bool $force = false): ?PosDailySalesReport
    {
        $targetDate = ($date instanceof Carbon ? $date->copy() : Carbon::parse((string) $date))->startOfDay();
        $dateString = $targetDate->toDateString();

        if (! $force && PosDailySalesReport::whereDate('report_date', $dateString)->exists()) {
            return null;
        }

        $bills = PosBill::query()
            ->with('cashier:id,name,email')
            ->whereDate('created_at', $dateString)
            ->where('status', PosBill::STATUS_PAID)
            ->orderBy('id')
            ->get();

        if ($bills->isEmpty() && ! $force) {
            return null;
        }

        $totalSales = 0.0;
        $itemsCount = 0;
        $byMethod = [
            'cash' => 0.0,
            'card' => 0.0,
            'bank_transfer' => 0.0,
            'qr' => 0.0,
        ];

        $serializedBills = [];
        foreach ($bills as $bill) {
            $amt = (float) $bill->total_amount;
            $totalSales += $amt;

            $method = $bill->payment_method;
            if (array_key_exists($method, $byMethod)) {
                $byMethod[$method] += $amt;
            }

            $lines = $bill->items ?? [];
            foreach ($lines as $line) {
                $itemsCount += (int) ($line['quantity'] ?? 0);
            }

            $serializedBills[] = [
                'bill_number' => $bill->bill_number,
                'time' => $bill->created_at?->copy()->timezone('Asia/Colombo')->format('h:i A') ?? '',
                'customer_name' => $bill->customer_name ?: 'Walk-in Customer',
                'payment_method_label' => $bill->paymentMethodLabel(),
                'cashier_name' => $bill->cashier?->name ?: 'Cashier',
                'total_amount' => round($amt, 2),
                'items' => $lines,
            ];
        }

        $recipients = array_values(array_unique(array_filter([
            config('mail.from.address') ?: 'ctcsrilanka1966@gmail.com',
            User::PROTECTED_PRIMARY_ADMIN_EMAIL,
        ])));

        Mail::to($recipients)->send(new PosDailySalesMail([
            'shop_name' => (string) config('delivery.shop_name', 'Christi Trade Center'),
            'report_date' => $dateString,
            'date_label' => $targetDate->format('d M Y'),
            'bills_count' => $bills->count(),
            'items_count' => $itemsCount,
            'total_sales' => round($totalSales, 2),
            'by_method' => array_map(fn ($v) => round($v, 2), $byMethod),
            'bills' => $serializedBills,
            'generated_at' => now()->format('d M Y, h:i A'),
        ]));

        return PosDailySalesReport::updateOrCreate(
            ['report_date' => $dateString],
            [
                'bills_count' => $bills->count(),
                'items_count' => $itemsCount,
                'total_sales' => round($totalSales, 2),
                'sent_at' => now(),
            ]
        );
    }

    public function isEmailDaySalesWindowOpen(?Carbon $nowColombo = null): bool
    {
        $localNow = ($nowColombo ? $nowColombo->copy() : Carbon::now('Asia/Colombo'))->timezone('Asia/Colombo');

        if ($localNow->isSunday()) {
            return $localNow->hour >= 14;
        }

        return $localNow->hour >= 21;
    }

    public function emailWindowBlockedMessage(?Carbon $nowColombo = null): string
    {
        $localNow = ($nowColombo ? $nowColombo->copy() : Carbon::now('Asia/Colombo'))->timezone('Asia/Colombo');

        if ($localNow->isSunday()) {
            return 'Email Day Sales is only active on Sunday after 2:00 PM (Sri Lanka time).';
        }

        return 'Email Day Sales is only active Monday to Saturday after 9:00 PM (Sri Lanka time).';
    }

    /**
     * Send end-of-day emails for completed previous days (< today), and for today once past 10:00 PM local time.
     */
    public function dispatchPendingCompletedDays(bool $includeAfterTenPmToday = true): int
    {
        $today = Carbon::today()->toDateString();
        $isAfterTenPmLocal = Carbon::now('Asia/Colombo')->hour >= 22;

        $alreadySentCounts = PosDailySalesReport::query()
            ->get(['report_date', 'bills_count'])
            ->mapWithKeys(fn ($r) => [Carbon::parse((string) $r->report_date)->toDateString() => (int) $r->bills_count])
            ->all();

        $pendingQuery = PosBill::query()
            ->select(DB::raw('DATE(created_at) as bill_date'), DB::raw('COUNT(*) as bills_count'))
            ->where('status', PosBill::STATUS_PAID)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('bill_date');

        if ($includeAfterTenPmToday && $isAfterTenPmLocal) {
            $pendingQuery->whereDate('created_at', '<=', $today);
        } else {
            $pendingQuery->whereDate('created_at', '<', $today);
        }

        $pendingRows = $pendingQuery->get();

        $sentCount = 0;
        foreach ($pendingRows as $row) {
            $dateString = (string) $row->bill_date;
            $actualCount = (int) $row->bills_count;
            $recordedCount = $alreadySentCounts[$dateString] ?? null;

            if ($dateString === $today) {
                // After 10:00 PM today, auto-email once if today has not yet been emailed.
                $needsSend = $actualCount > 0 && ($recordedCount === null || $recordedCount < $actualCount);
            } else {
                $needsSend = $recordedCount === null || $recordedCount < $actualCount;
            }

            if (! $needsSend) {
                continue;
            }

            try {
                if ($this->sendReportForDate($dateString, true) !== null) {
                    $sentCount++;
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $sentCount;
    }
}
