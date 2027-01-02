<?php

namespace App\Http\Controllers;

use App\Mail\PosProductUpdatedMail;
use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\CustomSection;
use App\Models\Perfume;
use App\Models\PosBill;
use App\Models\PosDailySalesReport;
use App\Models\PosLabelSetting;
use App\Models\PosProductSinhalaName;
use App\Models\Product;
use App\Models\Toy;
use App\Models\User;
use App\Services\PosDailySalesReportService;
use App\Services\SinhalaLabelTranslator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SuperAdminPosController extends Controller
{
    private const CATALOG_TYPE_MAP = [
        'product' => [
            'model' => Product::class,
            'department' => 'Foods',
            'prefix' => 'FD-',
        ],
        'perfume' => [
            'model' => Perfume::class,
            'department' => 'Perfumes',
            'prefix' => 'PF-',
        ],
        'toy' => [
            'model' => Toy::class,
            'department' => 'Toys',
            'prefix' => 'TY-',
        ],
        'cosmetic' => [
            'model' => Cosmetic::class,
            'department' => 'Cosmetics',
            'prefix' => 'CS-',
        ],
        'custom' => [
            'model' => CustomProduct::class,
            'department' => 'Custom',
            'prefix' => 'CT-',
        ],
    ];

    public function index()
    {
        app(PosDailySalesReportService::class)->dispatchPendingCompletedDays();

        $summary = $this->buildTodaySummary();
        $sections = CustomSection::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug']);

        return view('superadmin.index', [
            'summary' => $summary,
            'customSections' => $sections,
            'shopName' => (string) config('delivery.shop_name', 'Christi Trade Center'),
            'shopAddress' => 'BANDKADA JUNCTION,KATUNERIYA',
            'shopPhone' => '074 258 3875 / 07777-48 663',
        ]);
    }

    public function catalog(): JsonResponse
    {
        $items = [];
        $sinhalaMap = PosProductSinhalaName::query()
            ->get(['catalog_type', 'catalog_id', 'sinhala_name'])
            ->mapWithKeys(fn ($row) => ["{$row->catalog_type}-{$row->catalog_id}" => $row->sinhala_name]);
        $translator = app(SinhalaLabelTranslator::class);

        foreach (self::CATALOG_TYPE_MAP as $type => $meta) {
            /** @var class-string<Model> $modelClass */
            $modelClass = $meta['model'];
            $query = $modelClass::query();

            if ($type === 'custom') {
                $query->with('section:id,name');
            }

            $rows = $query->orderBy('name')->get([
                'id',
                ...(($type === 'custom') ? ['custom_section_id'] : []),
                'product_code',
                'category',
                'name',
                'brand',
                'origin',
                'size_weight',
                'cost_price',
                'selling_price',
                'quantity',
                'manufacture_date',
                'expire_date',
                'image_1',
            ]);

            foreach ($rows as $row) {
                $department = $type === 'custom'
                    ? ($row->section?->name ?: 'Other')
                    : $meta['department'];

                $key = "{$type}-{$row->id}";
                $sinhalaName = $sinhalaMap->get($key) ?: $translator->generate((string) $row->name);
                $items[] = $this->serializeCatalogItem($row, $type, $department, $sinhalaName);
            }
        }

        return response()->json([
            'items' => $items,
            'count' => count($items),
        ]);
    }

    public function bills(Request $request): JsonResponse
    {
        app(PosDailySalesReportService::class)->dispatchPendingCompletedDays();

        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $date = trim((string) $request->query('date', ''));

        $query = PosBill::query()
            ->with('cashier:id,name,email')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('bill_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if (in_array($status, [PosBill::STATUS_PAID, PosBill::STATUS_VOIDED], true)) {
            $query->where('status', $status);
        }

        if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $query->whereDate('created_at', $date);
        }

        $sentReports = PosDailySalesReport::query()
            ->get(['report_date', 'bills_count', 'sent_at'])
            ->mapWithKeys(fn ($r) => [Carbon::parse((string) $r->report_date)->toDateString() => $r]);

        $dailyCounts = PosBill::query()
            ->select(
                DB::raw('DATE(created_at) as bill_date'),
                DB::raw('COUNT(*) as bills_count'),
                DB::raw('SUM(total_amount) as total_sales')
            )
            ->where('status', PosBill::STATUS_PAID)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderByDesc('bill_date')
            ->limit(62)
            ->get();

        $actualCountByDate = $dailyCounts->mapWithKeys(fn ($r) => [(string) $r->bill_date => (int) $r->bills_count]);
        $effectiveSentReports = $sentReports->filter(function ($report, $dateKey) use ($actualCountByDate) {
            $actual = $actualCountByDate->get($dateKey);
            return $actual !== null && (int) $report->bills_count >= $actual;
        })->map(fn ($report) => $report->sent_at);

        $bills = $query->limit(200)->get()->map(fn (PosBill $bill) => $this->serializeBill($bill, $effectiveSentReports));

        $dailyRows = $dailyCounts
            ->map(function ($row) use ($effectiveSentReports) {
                $d = (string) $row->bill_date;

                return [
                    'date' => $d,
                    'date_label' => Carbon::parse($d)->format('d M Y'),
                    'bills_count' => (int) $row->bills_count,
                    'total_sales' => round((float) $row->total_sales, 2),
                    'emailed' => $effectiveSentReports->has($d),
                ];
            });

        return response()->json([
            'bills' => $bills,
            'summary' => $this->buildTodaySummary(),
            'daily_history' => $dailyRows,
            'today_date' => Carbon::now('Asia/Colombo')->toDateString(),
        ]);
    }

    public function emailDailySales(Request $request, PosDailySalesReportService $service): JsonResponse
    {
        $dateInput = trim((string) $request->input('date', ''));
        $targetDate = ($dateInput !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateInput))
            ? $dateInput
            : Carbon::now('Asia/Colombo')->toDateString();

        $actualPaidCount = PosBill::query()
            ->whereDate('created_at', $targetDate)
            ->where('status', PosBill::STATUS_PAID)
            ->count();

        $existingReport = PosDailySalesReport::whereDate('report_date', $targetDate)->first();
        if ($existingReport && (int) $existingReport->bills_count >= $actualPaidCount) {
            return response()->json([
                'message' => 'Daily sales email has already been sent for ' . Carbon::parse($targetDate)->format('d M Y') . '.',
            ], 422);
        }

        if (! $service->isEmailDaySalesWindowOpen()) {
            return response()->json([
                'message' => $service->emailWindowBlockedMessage(),
            ], 422);
        }

        $report = $service->sendReportForDate($targetDate, true);

        return response()->json([
            'message' => "Daily sales email sent for " . Carbon::parse($targetDate)->format('d M Y') . " ({$report->bills_count} bills, Rs. " . number_format((float) $report->total_sales, 2) . ').',
            'report' => [
                'date' => $targetDate,
                'bills_count' => (int) $report->bills_count,
                'total_sales' => (float) $report->total_sales,
            ],
        ]);
    }

    public function storeBill(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:40'],
            'payment_method' => ['required', Rule::in(PosBill::PAYMENT_METHODS)],
            'discount_type' => ['required', Rule::in(['fixed', 'percent'])],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'service_charge' => ['nullable', 'numeric', 'min:0'],
            'amount_tendered' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.is_custom' => ['nullable', 'boolean'],
            'items.*.type' => ['nullable', Rule::in(array_keys(self::CATALOG_TYPE_MAP))],
            'items.*.id' => ['nullable', 'integer', 'min:1'],
            'items.*.name' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $bill = DB::transaction(function () use ($validated, $request) {
            $lineItems = [];
            $subtotal = 0.0;
            $costTotal = 0.0;

            foreach ($validated['items'] as $index => $entry) {
                $qty = (int) $entry['quantity'];
                $isCustom = ! empty($entry['is_custom']);

                if ($isCustom) {
                    $name = trim((string) ($entry['name'] ?? ''));
                    if ($name === '' || ! isset($entry['unit_price'])) {
                        throw ValidationException::withMessages([
                            "items.{$index}" => 'Custom items require both a name and a unit price.',
                        ]);
                    }

                    $unitPrice = round((float) $entry['unit_price'], 2);
                    $lineTotal = round($unitPrice * $qty, 2);
                    $subtotal += $lineTotal;

                    $lineItems[] = [
                        'key' => 'adhoc-' . ($index + 1),
                        'type' => 'adhoc',
                        'id' => null,
                        'product_code' => 'CUSTOM',
                        'name' => $name,
                        'brand' => null,
                        'size_weight' => null,
                        'catalog_price' => $unitPrice,
                        'unit_price' => $unitPrice,
                        'cost_price' => 0.0,
                        'quantity' => $qty,
                        'line_total' => $lineTotal,
                        'is_custom' => true,
                    ];

                    continue;
                }

                $type = (string) ($entry['type'] ?? '');
                $id = (int) ($entry['id'] ?? 0);
                $modelClass = self::CATALOG_TYPE_MAP[$type]['model'] ?? null;

                if (! $modelClass || $id < 1) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'Invalid catalog item reference.',
                    ]);
                }

                /** @var Model|null $model */
                $model = $modelClass::where('id', $id)->lockForUpdate()->first();

                if (! $model) {
                    throw ValidationException::withMessages([
                        "items.{$index}" => 'One of the selected items could not be found.',
                    ]);
                }

                if ((int) $model->quantity < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "{$model->name} only has {$model->quantity} left in stock.",
                    ]);
                }

                $catalogPrice = round((float) $model->selling_price, 2);
                $unitPrice = isset($entry['unit_price']) && $entry['unit_price'] !== ''
                    ? round((float) $entry['unit_price'], 2)
                    : $catalogPrice;
                $costPrice = round((float) $model->cost_price, 2);
                $lineTotal = round($unitPrice * $qty, 2);

                $model->decrement('quantity', $qty);

                $subtotal += $lineTotal;
                $costTotal += round($costPrice * $qty, 2);

                $lineItems[] = [
                    'key' => "{$type}-{$model->id}",
                    'type' => $type,
                    'id' => (int) $model->id,
                    'product_code' => (string) ($model->product_code ?? ''),
                    'name' => (string) $model->name,
                    'brand' => (string) ($model->brand ?? ''),
                    'size_weight' => (string) ($model->size_weight ?? ''),
                    'catalog_price' => $catalogPrice,
                    'unit_price' => $unitPrice,
                    'cost_price' => $costPrice,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                    'is_custom' => false,
                ];
            }

            $subtotal = round($subtotal, 2);
            $discountType = $validated['discount_type'];
            $discountValue = round((float) ($validated['discount_value'] ?? 0), 2);

            if ($discountType === 'percent') {
                $discountValue = min(100.0, max(0.0, $discountValue));
                $discountAmount = round($subtotal * ($discountValue / 100.0), 2);
            } else {
                $discountAmount = min($subtotal, max(0.0, $discountValue));
            }

            $serviceCharge = round(max(0.0, (float) ($validated['service_charge'] ?? 0)), 2);
            $totalAmount = round(max(0.0, $subtotal - $discountAmount + $serviceCharge), 2);

            $paymentMethod = $validated['payment_method'];
            if ($paymentMethod === 'cash') {
                $tendered = isset($validated['amount_tendered']) && $validated['amount_tendered'] !== ''
                    ? round((float) $validated['amount_tendered'], 2)
                    : $totalAmount;

                if ($tendered < $totalAmount) {
                    throw ValidationException::withMessages([
                        'amount_tendered' => 'Cash tendered (Rs. ' . number_format($tendered, 2) . ') is less than the bill total (Rs. ' . number_format($totalAmount, 2) . ').',
                    ]);
                }

                $changeDue = round(max(0.0, $tendered - $totalAmount), 2);
            } else {
                $tendered = $totalAmount;
                $changeDue = 0.0;
            }

            $customerName = trim((string) ($validated['customer_name'] ?? ''));

            return PosBill::create([
                'bill_number' => $this->generateBillNumber(),
                'cashier_id' => $request->user()?->id,
                'customer_name' => $customerName !== '' ? $customerName : 'Walk-in Customer',
                'customer_phone' => trim((string) ($validated['customer_phone'] ?? '')) ?: null,
                'payment_method' => $paymentMethod,
                'subtotal' => $subtotal,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'discount_amount' => $discountAmount,
                'service_charge' => $serviceCharge,
                'total_amount' => $totalAmount,
                'amount_tendered' => $tendered,
                'change_due' => $changeDue,
                'cost_total' => round($costTotal, 2),
                'items' => $lineItems,
                'notes' => trim((string) ($validated['notes'] ?? '')) ?: null,
                'status' => PosBill::STATUS_PAID,
            ]);
        });

        $bill->load('cashier:id,name,email');
        // Any new sale today invalidates an earlier partial day-report so end-of-day emails all sales.
        PosDailySalesReport::whereDate('report_date', Carbon::today()->toDateString())->delete();
        app(PosDailySalesReportService::class)->dispatchPendingCompletedDays(false);

        return response()->json([
            'message' => "Bill {$bill->bill_number} completed.",
            'bill' => $this->serializeBill($bill),
            'summary' => $this->buildTodaySummary(),
        ], 201);
    }

    public function voidBill(Request $request, PosBill $posBill): JsonResponse
    {
        return response()->json([
            'message' => 'POS bills are permanently archived in daily history and cannot be deleted or voided.',
        ], 403);
    }

    public function receipt(PosBill $posBill)
    {
        $posBill->load('cashier:id,name,email');

        return view('superadmin.receipt', [
            'bill' => $posBill,
            'shopName' => (string) config('delivery.shop_name', 'Christi Trade Center'),
            'shopAddress' => 'BANDKADA JUNCTION,KATUNERIYA',
            'shopPhone' => '074 258 3875 / 07777-48 663',
        ]);
    }

    public function labels()
    {
        $savedLabelSettings = PosLabelSetting::getSavedDefault();
        $defaultRegNo = '26/3259';
        if (is_array($savedLabelSettings) && isset($savedLabelSettings['reg_no']) && trim((string) $savedLabelSettings['reg_no']) !== '') {
            $defaultRegNo = trim((string) $savedLabelSettings['reg_no']);
        }

        return view('superadmin.labels', [
            'shopName' => (string) config('delivery.shop_name', 'Christi Trade Center'),
            'shopAddress' => 'BANDKADA JUNCTION,KATUNERIYA',
            'shopPhone' => '031-22 52 606',
            'defaultRegNo' => $defaultRegNo,
            'savedLabelSettings' => $savedLabelSettings,
        ]);
    }

    public function saveLabelSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'size_key' => ['required', 'string', Rule::in([
                '50x50', '50x40', '60x40', '50x30',
                '40x30-2', '40x30', '38x25-2', '50x25-2',
                '70x50', '80x50', '100x50', 'custom',
            ])],
            'rotation' => ['required', 'string', Rule::in(['0', '90', '-90', '180'])],
            'reg_no' => ['nullable', 'string', 'max:64'],
            'settings' => ['required', 'array'],
            'settings.customSize' => ['nullable', 'array'],
            'settings.customSize.widthMm' => ['nullable', 'numeric', 'min:20', 'max:120'],
            'settings.customSize.heightMm' => ['nullable', 'numeric', 'min:15', 'max:150'],
            'settings.customSize.columns' => ['nullable', 'integer', 'min:1', 'max:4'],
            'settings.customSize.gapMm' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'settings.offsetX' => ['nullable', 'numeric', 'min:-20', 'max:20'],
            'settings.offsetY' => ['nullable', 'numeric', 'min:-20', 'max:20'],
            'settings.scale' => ['nullable', 'integer', 'min:60', 'max:150'],
            'settings.show' => ['nullable', 'array'],
            'settings.show.*' => ['boolean'],
            'settings.hideEmptySpecs' => ['nullable', 'boolean'],
            'settings.showPrintBorder' => ['nullable', 'boolean'],
            'settings.storeName' => ['nullable', 'string', 'max:120'],
            'settings.storeAddress' => ['nullable', 'string', 'max:160'],
            'settings.storePhone' => ['nullable', 'string', 'max:64'],
            'settings.mrpLabel' => ['nullable', 'string', 'max:64'],
            'settings.regLabel' => ['nullable', 'string', 'max:64'],
            'settings.dateFormat' => ['nullable', 'string', Rule::in(['YYYY-MM-DD', 'DD/MM/YYYY', 'DD-MM-YYYY', 'MM/YYYY', 'YYYY/MM'])],
            'settings.customNote' => ['nullable', 'string', 'max:160'],
            'settings.customNotePos' => ['nullable', 'string', Rule::in(['below-specs', 'below-mrp', 'above-barcode'])],
            'settings.emptyText' => ['nullable', 'string', 'max:16'],
            'settings.paddingPreset' => ['nullable', 'string', Rule::in(['default', 'tight', 'relaxed'])],
            'settings.uppercaseName' => ['nullable', 'boolean'],
            'settings.nameAlign' => ['nullable', 'string', Rule::in(['center', 'left', 'right'])],
            'settings.bold' => ['nullable', 'array'],
            'settings.bold.*' => ['boolean'],
            'settings.elementScale' => ['nullable', 'array'],
            'settings.elementScale.name' => ['nullable', 'integer', 'min:60', 'max:160'],
            'settings.elementScale.sinhala' => ['nullable', 'integer', 'min:60', 'max:160'],
            'settings.elementScale.specs' => ['nullable', 'integer', 'min:60', 'max:160'],
            'settings.elementScale.price' => ['nullable', 'integer', 'min:60', 'max:160'],
            'settings.elementScale.store' => ['nullable', 'integer', 'min:60', 'max:160'],
            'settings.elementScale.barcodeHeight' => ['nullable', 'integer', 'min:50', 'max:200'],
            'settings.elementScale.barcodeWidth' => ['nullable', 'integer', 'min:50', 'max:100'],
            'settings.customFields' => ['nullable', 'array', 'max:12'],
            'settings.customFields.*.id' => ['nullable', 'string', 'max:40'],
            'settings.customFields.*.label' => ['nullable', 'string', 'max:80'],
            'settings.customFields.*.value' => ['nullable', 'string', 'max:120'],
            'settings.customFields.*.enabled' => ['nullable', 'boolean'],
        ]);

        $rawSettings = $validated['settings'];
        foreach (['storeName', 'storeAddress', 'storePhone', 'mrpLabel', 'regLabel', 'customNote', 'emptyText'] as $strKey) {
            if (array_key_exists($strKey, $rawSettings) && $rawSettings[$strKey] === null) {
                $rawSettings[$strKey] = '';
            }
        }

        if (! isset($rawSettings['customFields']) || ! is_array($rawSettings['customFields'])) {
            $rawSettings['customFields'] = [];
        } else {
            $rawSettings['customFields'] = array_values(array_map(function ($field) {
                $row = is_array($field) ? $field : [];
                $id = trim((string) ($row['id'] ?? ''));

                return [
                    'id' => $id !== '' ? substr($id, 0, 40) : ('cf_' . uniqid()),
                    'label' => trim((string) ($row['label'] ?? '')),
                    'value' => trim((string) ($row['value'] ?? '')),
                    'enabled' => array_key_exists('enabled', $row) ? (bool) $row['enabled'] : true,
                ];
            }, $rawSettings['customFields']));
        }

        $regNo = trim((string) ($validated['reg_no'] ?? ''));

        $record = PosLabelSetting::updateOrCreate(
            ['preset_key' => PosLabelSetting::DEFAULT_KEY],
            [
                'size_key' => $validated['size_key'],
                'rotation' => $validated['rotation'],
                'reg_no' => $regNo !== '' ? $regNo : null,
                'settings' => $rawSettings,
                'updated_by' => $request->user()?->id,
            ]
        );

        return response()->json([
            'saved' => true,
            'message' => 'Label settings saved to database. Next time you print, these settings will load automatically.',
            'data' => [
                'size_key' => $record->size_key,
                'rotation' => $record->rotation,
                'reg_no' => $record->reg_no,
                'settings' => $record->settings,
                'updated_at' => $record->updated_at?->toIso8601String(),
            ],
        ]);
    }

    public function resetLabelSettings(): JsonResponse
    {
        if (Schema::hasTable('pos_label_settings')) {
            PosLabelSetting::where('preset_key', PosLabelSetting::DEFAULT_KEY)->delete();
        }

        return response()->json([
            'reset' => true,
            'message' => 'Saved database preset cleared. Restored factory default (50×50mm 2/Row, 0°, 0mm, 100%).',
        ]);
    }

    public function saveSinhalaName(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(array_keys(self::CATALOG_TYPE_MAP))],
            'id' => ['required', 'integer', 'min:1'],
            'sinhala_name' => ['nullable', 'string', 'max:255'],
        ]);

        $cleanName = trim((string) ($validated['sinhala_name'] ?? ''));

        if ($cleanName === '') {
            PosProductSinhalaName::where('catalog_type', $validated['type'])
                ->where('catalog_id', $validated['id'])
                ->delete();
        } else {
            PosProductSinhalaName::updateOrCreate(
                [
                    'catalog_type' => $validated['type'],
                    'catalog_id' => $validated['id'],
                ],
                [
                    'sinhala_name' => $cleanName,
                ]
            );
        }

        return response()->json([
            'saved' => true,
            'sinhala_name' => $cleanName,
        ]);
    }

    public function information()
    {
        $departmentCounts = [];
        $totalProducts = 0;

        foreach (self::CATALOG_TYPE_MAP as $meta) {
            /** @var class-string<Model> $modelClass */
            $modelClass = $meta['model'];
            $count = (int) $modelClass::query()->count();
            $departmentCounts[] = [
                'label' => $meta['department'],
                'count' => $count,
            ];
            $totalProducts += $count;
        }

        return view('superadmin.information', [
            'shopName' => (string) config('delivery.shop_name', 'Christi Trade Center'),
            'shopAddress' => (string) config('delivery.shop_address', 'Bandkada Junction, Katuneriya, Wennappuwa'),
            'shopPhone' => '074 258 3875',
            'totalProducts' => $totalProducts,
            'departmentCounts' => $departmentCounts,
        ]);
    }

    public function generateProductCode(Request $request): JsonResponse
    {
        $target = (string) $request->query('department', 'product');
        $type = str_starts_with($target, 'custom:') ? 'custom' : $target;
        if (! array_key_exists($type, self::CATALOG_TYPE_MAP)) {
            $type = 'product';
        }

        $prefix = self::CATALOG_TYPE_MAP[$type]['prefix'];
        $modelClass = self::CATALOG_TYPE_MAP[$type]['model'];
        $maxNum = 1000;

        $codes = $modelClass::query()->pluck('product_code');
        foreach ($codes as $code) {
            if (is_string($code) && preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/i', trim($code), $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $next = $maxNum + 1;
        do {
            $candidate = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while ($this->productCodeExists($candidate));

        return response()->json(['code' => $candidate]);
    }

    public function storeProduct(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'department_target' => ['required', 'string', 'max:40'],
            'product_code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'sinhala_name' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'brand' => ['nullable', 'string', 'max:120'],
            'origin' => ['nullable', 'string', 'max:80'],
            'size_weight' => ['nullable', 'string', 'max:80'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'image_1' => ['nullable', 'image', 'max:4096'],
        ]);

        $target = trim($validated['department_target']);
        $customSection = null;
        if (str_starts_with($target, 'custom:')) {
            $type = 'custom';
            $sectionId = (int) substr($target, 7);
            $customSection = CustomSection::where('is_active', true)->find($sectionId);
            if (! $customSection) {
                throw ValidationException::withMessages([
                    'department_target' => 'Selected custom department was not found.',
                ]);
            }
        } elseif (array_key_exists($target, self::CATALOG_TYPE_MAP) && $target !== 'custom') {
            $type = $target;
        } else {
            throw ValidationException::withMessages([
                'department_target' => 'Invalid product department.',
            ]);
        }

        $code = strtoupper(trim($validated['product_code']));
        if ($this->productCodeExists($code)) {
            throw ValidationException::withMessages([
                'product_code' => "Item code {$code} already exists. Click Generate Code or enter a unique code.",
            ]);
        }

        /** @var class-string<Model> $modelClass */
        $modelClass = self::CATALOG_TYPE_MAP[$type]['model'];
        $imagePath = $request->hasFile('image_1')
            ? $request->file('image_1')->store('products', 'public')
            : ($type === 'custom' ? null : '');

        $category = trim((string) ($validated['category'] ?? ''));
        $data = [
            'product_code' => $code,
            'category' => $category !== '' ? $category : 'General',
            'name' => trim($validated['name']),
            'brand' => trim((string) ($validated['brand'] ?? '')) ?: null,
            'origin' => trim((string) ($validated['origin'] ?? '')) ?: null,
            'size_weight' => trim((string) ($validated['size_weight'] ?? '')) ?: null,
            'cost_price' => round((float) ($validated['cost_price'] ?? 0), 2),
            'selling_price' => round((float) $validated['selling_price'], 2),
            'quantity' => (int) $validated['quantity'],
            'image_1' => $imagePath,
        ];

        if ($type === 'perfume') {
            $data['collection'] = 'Original Perfumes';
        } elseif ($type === 'custom') {
            $data['custom_section_id'] = $customSection->id;
        }

        $created = $modelClass::create($data);
        $department = $type === 'custom' ? $customSection->name : self::CATALOG_TYPE_MAP[$type]['department'];

        $customSinhala = trim((string) ($validated['sinhala_name'] ?? ''));
        $sinhalaName = $customSinhala !== ''
            ? $customSinhala
            : app(SinhalaLabelTranslator::class)->generate((string) $created->name);
        if ($sinhalaName !== '') {
            PosProductSinhalaName::updateOrCreate(
                ['catalog_type' => $type, 'catalog_id' => $created->id],
                ['sinhala_name' => $sinhalaName]
            );
        }

        $this->sendStockUpdateEmail($request, $created, $type, $department, 'New Product Added', null);

        return response()->json([
            'message' => "{$created->name} added to {$department}.",
            'item' => $this->serializeCatalogItem($created, $type, $department, $sinhalaName),
        ], 201);
    }

    public function updateProductPrice(Request $request, string $type, int $id): JsonResponse
    {
        $modelClass = self::CATALOG_TYPE_MAP[$type]['model'] ?? null;
        abort_unless($modelClass !== null, 404);

        $validated = $request->validate([
            'selling_price' => ['required', 'numeric', 'min:0'],
        ]);

        $query = $modelClass::query();
        if ($type === 'custom') {
            $query->with('section:id,name');
        }

        /** @var Model $model */
        $model = $query->findOrFail($id);
        $oldPrice = (float) $model->selling_price;
        $newPrice = round((float) $validated['selling_price'], 2);
        $model->update(['selling_price' => $newPrice]);

        $department = $type === 'custom'
            ? ($model->section?->name ?: 'Custom')
            : self::CATALOG_TYPE_MAP[$type]['department'];

        $this->sendStockUpdateEmail($request, $model, $type, $department, 'Stock Price Updated', $oldPrice);

        return response()->json([
            'message' => "{$model->name} stock price updated to Rs. " . number_format($newPrice, 2) . '.',
            'selling_price' => (float) $model->selling_price,
        ]);
    }

    private function sendStockUpdateEmail(
        Request $request,
        Model $model,
        string $type,
        string $department,
        string $actionLabel,
        ?float $oldSellingPrice
    ): void {
        try {
            $storeEmail = config('mail.from.address') ?: 'ctcsrilanka1966@gmail.com';
            $recipients = array_values(array_unique(array_filter([
                $storeEmail,
                User::PROTECTED_PRIMARY_ADMIN_EMAIL,
            ])));

            $user = $request->user();
            $updatedBy = $user ? "{$user->name} ({$user->email})" : 'Cashier';

            Mail::to($recipients)->send(new PosProductUpdatedMail([
                'action_label' => $actionLabel,
                'type' => $type,
                'department' => $department,
                'product_code' => (string) ($model->product_code ?? ''),
                'name' => (string) $model->name,
                'category' => (string) ($model->category ?? ''),
                'brand' => (string) ($model->brand ?? ''),
                'size_weight' => (string) ($model->size_weight ?? ''),
                'origin' => (string) ($model->origin ?? ''),
                'cost_price' => (float) ($model->cost_price ?? 0),
                'old_selling_price' => $oldSellingPrice,
                'selling_price' => (float) ($model->selling_price ?? 0),
                'quantity' => (int) ($model->quantity ?? 0),
                'image_path' => $model->image_1 ?: null,
                'updated_by' => $updatedBy,
                'updated_at' => now()->format('d M Y, h:i A'),
            ]));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    private function productCodeExists(string $code): bool
    {
        foreach (self::CATALOG_TYPE_MAP as $meta) {
            if ($meta['model']::where('product_code', $code)->exists()) {
                return true;
            }
        }

        return false;
    }

    private function serializeCatalogItem(Model $row, string $type, string $department, ?string $sinhalaName = null): array
    {
        return [
            'key' => "{$type}-{$row->id}",
            'id' => (int) $row->id,
            'type' => $type,
            'department' => $department,
            'category' => (string) ($row->category ?? ''),
            'product_code' => (string) ($row->product_code ?? ''),
            'name' => (string) $row->name,
            'sinhala_name' => $sinhalaName ?? '',
            'brand' => (string) ($row->brand ?? ''),
            'origin' => (string) ($row->origin ?? ''),
            'size_weight' => (string) ($row->size_weight ?? ''),
            'cost_price' => (float) $row->cost_price,
            'selling_price' => (float) $row->selling_price,
            'quantity' => (int) $row->quantity,
            'manufacture_date' => $row->manufacture_date ? $row->manufacture_date->format('Y-m-d') : null,
            'expire_date' => $row->expire_date ? $row->expire_date->format('Y-m-d') : null,
            'image_url' => $row->image_1 ? asset('storage/' . $row->image_1) : null,
        ];
    }

    private function generateBillNumber(): string
    {
        $prefix = 'POS-' . Carbon::now()->format('Ymd') . '-';
        $latest = PosBill::query()
            ->where('bill_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('bill_number');

        $seq = 1;
        if (is_string($latest) && preg_match('/(\d+)$/', $latest, $matches)) {
            $seq = ((int) $matches[1]) + 1;
        }

        while (PosBill::where('bill_number', $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT))->exists()) {
            $seq++;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    private function buildTodaySummary(): array
    {
        $todayBills = PosBill::query()
            ->whereDate('created_at', Carbon::today())
            ->where('status', PosBill::STATUS_PAID)
            ->get(['total_amount', 'cost_total', 'payment_method', 'items']);

        $revenue = 0.0;
        $cost = 0.0;
        $itemsSold = 0;
        $byMethod = [
            'cash' => 0.0,
            'card' => 0.0,
            'bank_transfer' => 0.0,
            'qr' => 0.0,
        ];

        foreach ($todayBills as $bill) {
            $amt = (float) $bill->total_amount;
            $revenue += $amt;
            $cost += (float) $bill->cost_total;
            $method = $bill->payment_method;
            if (array_key_exists($method, $byMethod)) {
                $byMethod[$method] += $amt;
            }
            foreach ($bill->items ?? [] as $item) {
                $itemsSold += (int) ($item['quantity'] ?? 0);
            }
        }

        return [
            'today_revenue' => round($revenue, 2),
            'today_bills' => $todayBills->count(),
            'today_items' => $itemsSold,
            'today_profit' => round($revenue - $cost, 2),
            'by_method' => array_map(fn ($v) => round($v, 2), $byMethod),
        ];
    }

    private function serializeBill(PosBill $bill, $sentReports = null): array
    {
        $localCreatedAt = $bill->created_at?->copy()->timezone('Asia/Colombo');
        $billDate = $localCreatedAt?->toDateString();
        $sentAt = null;
        if ($billDate !== null) {
            if ($sentReports !== null) {
                $sentAt = $sentReports->get($billDate);
            } else {
                $sentAt = PosDailySalesReport::whereDate('report_date', $billDate)->value('sent_at');
            }
        }

        return [
            'id' => $bill->id,
            'bill_number' => $bill->bill_number,
            'customer_name' => $bill->customer_name,
            'customer_phone' => $bill->customer_phone,
            'payment_method' => $bill->payment_method,
            'payment_method_label' => $bill->paymentMethodLabel(),
            'subtotal' => (float) $bill->subtotal,
            'discount_type' => $bill->discount_type,
            'discount_value' => (float) $bill->discount_value,
            'discount_amount' => (float) $bill->discount_amount,
            'service_charge' => (float) $bill->service_charge,
            'total_amount' => (float) $bill->total_amount,
            'amount_tendered' => $bill->amount_tendered !== null ? (float) $bill->amount_tendered : null,
            'change_due' => (float) $bill->change_due,
            'cost_total' => (float) $bill->cost_total,
            'profit' => round((float) $bill->total_amount - (float) $bill->cost_total, 2),
            'items' => $bill->items ?? [],
            'items_count' => collect($bill->items ?? [])->sum('quantity'),
            'notes' => $bill->notes,
            'status' => $bill->status,
            'voided_at' => $bill->voided_at?->copy()->timezone('Asia/Colombo')->format('d M Y, h:i A'),
            'void_reason' => $bill->void_reason,
            'cashier_name' => $bill->cashier?->name ?? 'Super Admin',
            'created_at' => $localCreatedAt?->format('d M Y, h:i A'),
            'receipt_date' => $localCreatedAt?->format('Y-m-d'),
            'receipt_time' => $localCreatedAt?->format('H:i:s'),
            'day_emailed' => $sentAt !== null,
            'day_emailed_at' => $sentAt ? Carbon::parse((string) $sentAt)->timezone('Asia/Colombo')->format('d M Y, h:i A') : null,
            'receipt_url' => route('pos.bills.receipt', $bill),
        ];
    }
}
