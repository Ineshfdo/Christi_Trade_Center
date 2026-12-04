<?php

namespace App\Services;

use App\Mail\ExpiringProductsMail;
use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class ExpiryAlertService
{
    public const ALERT_DAYS = 30;

    /**
     * Collect all catalog items whose expire_date is within $days days (or already expired).
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getExpiringProducts(int $days = self::ALERT_DAYS): Collection
    {
        $today = Carbon::today();
        $cutoff = $today->copy()->addDays($days)->endOfDay();

        $sources = [
            ['model' => Product::class, 'tab' => 'foods', 'section' => 'Foods', 'route' => 'products.show'],
            ['model' => Perfume::class, 'tab' => 'perfumes', 'section' => 'Perfumes', 'route' => 'perfumes.show'],
            ['model' => Toy::class, 'tab' => 'toys', 'section' => 'Toys', 'route' => 'toys.show'],
            ['model' => Cosmetic::class, 'tab' => 'cosmetics', 'section' => 'Cosmetics', 'route' => 'cosmetics.show'],
        ];

        $items = collect();

        foreach ($sources as $src) {
            $rows = $src['model']::query()
                ->whereNotNull('expire_date')
                ->whereDate('expire_date', '<=', $cutoff)
                ->get();

            foreach ($rows as $row) {
                $showUrl = route($src['route'], $row);
                $items->push($this->formatItem($row, $src['tab'], $src['section'], $showUrl, $today));
            }
        }

        $customRows = CustomProduct::with('section')
            ->whereNotNull('expire_date')
            ->whereDate('expire_date', '<=', $cutoff)
            ->get();

        foreach ($customRows as $row) {
            $tab = 'section-' . $row->custom_section_id;
            $sectionName = $row->section?->name ?? 'Custom Section';
            $showUrl = $row->section ? route('custom-sections.show', [$row->section->slug, $row]) : null;
            $items->push($this->formatItem($row, $tab, $sectionName, $showUrl, $today));
        }

        return $items
            ->sortBy(fn (array $item) => $item['expire_date']->timestamp)
            ->values();
    }

    /**
     * Send an email listing all products expiring within $days days.
     */
    public function sendEmailAlert(int $days = self::ALERT_DAYS): int
    {
        $expiring = $this->getExpiringProducts($days);

        if ($expiring->isEmpty()) {
            return 0;
        }

        $storeEmail = config('mail.from.address') ?: 'ctcsrilanka1966@gmail.com';
        $recipients = User::where('role', User::ROLE_ADMIN)
            ->pluck('email')
            ->filter()
            ->push($storeEmail)
            ->unique()
            ->values()
            ->all();

        Mail::to($recipients)->send(new ExpiringProductsMail($expiring, $days));

        return $expiring->count();
    }

    private function formatItem(object $row, string $tab, string $sectionLabel, ?string $showUrl, Carbon $today): array
    {
        $expireDate = Carbon::parse($row->expire_date)->startOfDay();
        $daysRemaining = (int) $today->diffInDays($expireDate, false);

        return [
            'id' => $row->id,
            'tab' => $tab,
            'section_label' => $sectionLabel,
            'show_url' => $showUrl,
            'product_code' => $row->product_code,
            'name' => $row->name,
            'brand' => $row->brand,
            'size_weight' => $row->size_weight,
            'origin' => $row->origin,
            'category' => $row->category,
            'selling_price' => (float) $row->selling_price,
            'quantity' => (int) $row->quantity,
            'image_1' => $row->image_1,
            'manufacture_date' => $row->manufacture_date ? Carbon::parse($row->manufacture_date) : null,
            'expire_date' => $expireDate,
            'days_remaining' => $daysRemaining,
            'is_expired' => $daysRemaining < 0,
        ];
    }
}
