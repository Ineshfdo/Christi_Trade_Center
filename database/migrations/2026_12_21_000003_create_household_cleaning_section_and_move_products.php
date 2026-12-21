<?php

use App\Models\CustomProduct;
use App\Models\CustomSection;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const CLEANING_PRODUCT_CODES = [
        'FD-1298', 'FD-1299', 'FD-1300', 'FD-1301', 'FD-1302', 'FD-1303',
        'FD-1304', 'FD-1305', 'FD-1306', 'FD-1307', 'FD-1308', 'FD-1309',
        'FD-1310', 'FD-1311', 'FD-1312', 'FD-1313', 'FD-1314', 'FD-1315',
        'FD-1316', 'FD-1317', 'FD-1318', 'FD-1319', 'FD-1320', 'FD-1321',
        'FD-1322', 'FD-1323', 'FD-1324',
    ];

    public function up(): void
    {
        $section = CustomSection::updateOrCreate(
            ['slug' => 'household-cleaning'],
            [
                'name' => 'Household Cleaning',
                'description' => 'Italian & European household cleaners, detergents, degreasers, and home care essentials.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $products = Product::query()
            ->whereIn('product_code', self::CLEANING_PRODUCT_CODES)
            ->orderBy('id')
            ->get();

        foreach ($products as $product) {
            CustomProduct::updateOrCreate(
                ['product_code' => $product->product_code],
                [
                    'custom_section_id' => $section->id,
                    'category' => $product->category,
                    'name' => $product->name,
                    'brand' => $product->brand,
                    'origin' => $product->origin,
                    'size_weight' => $product->size_weight,
                    'description' => $product->description,
                    'cost_price' => $product->cost_price,
                    'selling_price' => $product->selling_price,
                    'quantity' => $product->quantity,
                    'manufacture_date' => $product->manufacture_date,
                    'expire_date' => $product->expire_date,
                    'image_1' => $product->image_1,
                    'image_2' => $product->image_2,
                    'image_3' => $product->image_3,
                    'image_4' => $product->image_4,
                ]
            );

            $product->delete();
        }
    }

    public function down(): void
    {
        $section = CustomSection::where('slug', 'household-cleaning')->first();

        if (! $section) {
            return;
        }

        $customProducts = CustomProduct::query()
            ->where('custom_section_id', $section->id)
            ->whereIn('product_code', self::CLEANING_PRODUCT_CODES)
            ->get();

        foreach ($customProducts as $item) {
            Product::updateOrCreate(
                ['product_code' => $item->product_code],
                [
                    'category' => $item->category,
                    'name' => $item->name,
                    'brand' => $item->brand,
                    'origin' => $item->origin,
                    'size_weight' => $item->size_weight,
                    'description' => $item->description,
                    'cost_price' => $item->cost_price,
                    'selling_price' => $item->selling_price,
                    'quantity' => $item->quantity,
                    'manufacture_date' => $item->manufacture_date,
                    'expire_date' => $item->expire_date,
                    'image_1' => $item->image_1,
                    'image_2' => $item->image_2,
                    'image_3' => $item->image_3,
                    'image_4' => $item->image_4,
                ]
            );

            $item->delete();
        }

        $section->delete();
    }
};
