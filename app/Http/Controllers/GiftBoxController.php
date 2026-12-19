<?php

namespace App\Http\Controllers;

use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\CustomSection;
use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GiftBoxController extends Controller
{
    public const SIZE_PRICES = [
        'small' => 350.00,
        'medium' => 450.00,
        'large' => 500.00,
    ];

    public const DECORATION_PRICE = 500.00;

    public function index()
    {
        $products = Product::query()
            ->where('quantity', '>', 0)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $p) => [
                'uid' => 'product-' . $p->id,
                'id' => $p->id,
                'type' => 'product',
                'name' => $p->name,
                'brand' => $p->brand ?: 'Christi Trade Center',
                'category' => 'Food & Store Items',
                'subcategory' => $p->category,
                'origin' => $p->origin,
                'size_weight' => $p->size_weight,
                'price' => (float) $p->selling_price,
                'stock' => (int) $p->quantity,
                'image' => $p->image_1 ? asset('storage/' . $p->image_1) : '',
            ]);

        $perfumes = Perfume::query()
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get()
            ->map(fn (Perfume $p) => [
                'uid' => 'perfume-' . $p->id,
                'id' => $p->id,
                'type' => 'perfume',
                'name' => $p->name,
                'brand' => $p->brand ?: 'Christi Trade Center',
                'category' => 'Perfumes',
                'subcategory' => $p->collection ?: 'Original Perfumes',
                'sub_subcategory' => $p->category,
                'origin' => $p->origin,
                'size_weight' => $p->size_weight,
                'price' => (float) $p->selling_price,
                'stock' => (int) $p->quantity,
                'image' => $p->image_1 ? asset('storage/' . $p->image_1) : '',
            ]);

        $toys = Toy::query()
            ->where('quantity', '>', 0)
            ->orderByRaw("CASE WHEN category = 'Dolls & Plush' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get()
            ->map(fn (Toy $t) => [
                'uid' => 'toy-' . $t->id,
                'id' => $t->id,
                'type' => 'toy',
                'name' => $t->name,
                'brand' => $t->brand ?: 'Christi Trade Center',
                'category' => 'Toys',
                'subcategory' => $t->category,
                'origin' => $t->origin,
                'size_weight' => $t->size_weight,
                'price' => (float) $t->selling_price,
                'stock' => (int) $t->quantity,
                'image' => $t->image_1 ? asset('storage/' . $t->image_1) : '',
            ]);

        $cosmetics = Cosmetic::query()
            ->where('quantity', '>', 0)
            ->orderBy('name')
            ->get()
            ->map(fn (Cosmetic $c) => [
                'uid' => 'cosmetic-' . $c->id,
                'id' => $c->id,
                'type' => 'cosmetic',
                'name' => $c->name,
                'brand' => $c->brand ?: 'Christi Trade Center',
                'category' => 'Cosmetics',
                'subcategory' => $c->category,
                'sub_subcategory' => $c->brand ?: null,
                'origin' => $c->origin,
                'size_weight' => $c->size_weight,
                'price' => (float) $c->selling_price,
                'stock' => (int) $c->quantity,
                'image' => $c->image_1 ? asset('storage/' . $c->image_1) : '',
            ]);

        $customItems = collect();
        if (Schema::hasTable('custom_sections') && Schema::hasTable('custom_products')) {
            $customSections = CustomSection::where('is_active', true)->orderBy('id')->get()->keyBy('id');
            if ($customSections->isNotEmpty()) {
                $customItems = CustomProduct::query()
                    ->whereIn('custom_section_id', $customSections->keys())
                    ->where('quantity', '>', 0)
                    ->orderBy('name')
                    ->get()
                    ->map(function (CustomProduct $cp) use ($customSections) {
                        $sectionName = $customSections->get($cp->custom_section_id)?->name ?? 'Other';

                        return [
                            'uid' => 'custom-' . $cp->id,
                            'id' => $cp->id,
                            'type' => 'custom',
                            'name' => $cp->name,
                            'brand' => $cp->brand ?: 'Christi Trade Center',
                            'category' => $sectionName,
                            'subcategory' => $cp->category,
                            'origin' => $cp->origin,
                            'size_weight' => $cp->size_weight,
                            'price' => (float) $cp->selling_price,
                            'stock' => (int) $cp->quantity,
                            'image' => $cp->image_1 ? asset('storage/' . $cp->image_1) : '',
                        ];
                    });
            }
        }

        $catalog = $products->concat($perfumes)->concat($toys)->concat($cosmetics)->concat($customItems)->values();

        $categories = $catalog
            ->groupBy('category')
            ->map(function ($items, $name) {
                $subs = $items
                    ->filter(fn ($i) => ! empty($i['subcategory']))
                    ->groupBy('subcategory')
                    ->map(function ($subItems, $subName) {
                        $children = $subItems
                            ->filter(fn ($i) => ! empty($i['sub_subcategory']))
                            ->groupBy('sub_subcategory')
                            ->map(fn ($cItems, $cName) => ['name' => $cName, 'total' => $cItems->count()])
                            ->sortBy('name')
                            ->values();

                        return [
                            'name' => $subName,
                            'total' => $subItems->count(),
                            'children' => $children,
                        ];
                    })
                    ->sortBy(function ($sub) use ($name) {
                        if ($name === 'Toys' && $sub['name'] === 'Dolls & Plush') {
                            return '0_' . $sub['name'];
                        }
                        if ($name === 'Perfumes' && $sub['name'] === 'Original Perfumes') {
                            return '0_' . $sub['name'];
                        }

                        return '1_' . $sub['name'];
                    })
                    ->values();

                return [
                    'name' => $name,
                    'total' => $items->count(),
                    'subcategories' => $subs,
                ];
            })
            ->sortBy('name')
            ->values();

        return view('gift-boxes.index', compact('catalog', 'categories'));
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'packaging' => ['required', 'in:box,bag,normal_bag'],
            'size' => ['required', 'in:small,medium,large'],
            'decorated' => ['required', 'boolean'],
            'packaging_description' => ['nullable', 'string', 'max:300'],
            'decoration_description' => ['nullable', 'string', 'max:300'],
            'gift_note' => ['nullable', 'string', 'max:300'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'integer'],
            'items.*.type' => ['nullable', 'in:product,perfume,toy,cosmetic,custom'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);
        $giftBoxes = session('gift_boxes', []);

        $bundleItems = [];
        $itemsTotal = 0.0;

        foreach ($validated['items'] as $entry) {
            $type = $entry['type'] ?? 'product';
            $model = match ($type) {
                'perfume' => Perfume::find($entry['id']),
                'toy' => Toy::find($entry['id']),
                'cosmetic' => Cosmetic::find($entry['id']),
                'custom' => CustomProduct::find($entry['id']),
                default => Product::find($entry['id']),
            };

            if (! $model || $model->quantity <= 0) {
                return response()->json([
                    'message' => ($model->name ?? 'Selected item') . ' is out of stock.',
                    'type' => 'error',
                ], 422);
            }

            $qty = (int) $entry['quantity'];
            $cartKey = $type === 'product' ? (string) $model->id : "{$type}-{$model->id}";
            $inCartQty = $cart[$cartKey]['quantity'] ?? 0;
            $inBoxesQty = collect($giftBoxes)
                ->flatMap(fn ($b) => $b['items'] ?? [])
                ->filter(fn ($i) => ($i['type'] ?? 'product') === $type && (int) $i['id'] === (int) $model->id)
                ->sum('quantity');

            if ($inCartQty + $inBoxesQty + $qty > (int) $model->quantity) {
                return response()->json([
                    'message' => "Cannot add {$qty} of {$model->name} (only {$model->quantity} in stock).",
                    'type' => 'error',
                ], 422);
            }

            $lineTotal = (float) $model->selling_price * $qty;
            $itemsTotal += $lineTotal;

            $bundleItems[] = [
                'id' => $model->id,
                'type' => $type,
                'product_code' => $model->product_code,
                'name' => $model->name,
                'brand' => $model->brand,
                'size_weight' => $model->size_weight,
                'origin' => $model->origin,
                'price' => (float) $model->selling_price,
                'image' => $model->image_1,
                'quantity' => $qty,
            ];
        }

        $packagingPrice = $validated['packaging'] === 'normal_bag'
            ? 0.0
            : self::SIZE_PRICES[$validated['size']];
        $decorationPrice = $validated['decorated'] ? self::DECORATION_PRICE : 0.0;
        $totalPrice = $itemsTotal + $packagingPrice + $decorationPrice;

        $uid = 'gb_' . Str::lower(Str::random(8));
        $giftBoxes[$uid] = [
            'uid' => $uid,
            'packaging' => $validated['packaging'],
            'size' => $validated['size'],
            'packaging_price' => $packagingPrice,
            'packaging_description' => $validated['packaging_description'] ?? null,
            'decorated' => (bool) $validated['decorated'],
            'decoration_price' => $decorationPrice,
            'decoration_description' => $validated['decorated'] ? ($validated['decoration_description'] ?? null) : null,
            'gift_note' => $validated['gift_note'] ?? null,
            'items' => $bundleItems,
            'items_count' => collect($bundleItems)->sum('quantity'),
            'items_total' => $itemsTotal,
            'total_price' => $totalPrice,
        ];

        session(['gift_boxes' => $giftBoxes]);

        $totalCount = collect($cart)->sum('quantity') + count($giftBoxes);
        $packagingLabel = $validated['packaging'] === 'box' ? 'Gift Box' : 'Gift Bag';

        return response()->json([
            'message' => "Custom {$packagingLabel} (" . ucfirst($validated['size']) . ') added to cart!',
            'cart_count' => $totalCount,
            'title' => 'Gift Added to Cart',
            'type' => 'gift',
        ]);
    }
}
