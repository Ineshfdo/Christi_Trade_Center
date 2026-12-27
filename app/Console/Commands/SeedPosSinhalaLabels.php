<?php

namespace App\Console\Commands;

use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\Perfume;
use App\Models\PosProductSinhalaName;
use App\Models\Product;
use App\Models\Toy;
use App\Services\SinhalaLabelTranslator;
use Illuminate\Console\Command;

class SeedPosSinhalaLabels extends Command
{
    protected $signature = 'pos:seed-sinhala-labels {--overwrite : Regenerate existing Sinhala label names}';

    protected $description = 'Populate POS-only Sinhala product names for Print Labels (not shown on storefront)';

    public function handle(SinhalaLabelTranslator $translator): int
    {
        $map = [
            'product' => Product::class,
            'perfume' => Perfume::class,
            'toy' => Toy::class,
            'cosmetic' => Cosmetic::class,
            'custom' => CustomProduct::class,
        ];

        $overwrite = (bool) $this->option('overwrite');
        $created = 0;

        foreach ($map as $type => $modelClass) {
            $rows = $modelClass::query()->get(['id', 'name']);
            foreach ($rows as $row) {
                $exists = PosProductSinhalaName::where('catalog_type', $type)
                    ->where('catalog_id', $row->id)
                    ->exists();

                if ($exists && ! $overwrite) {
                    continue;
                }

                $sinhala = $translator->generate((string) $row->name);
                if ($sinhala === '') {
                    continue;
                }

                PosProductSinhalaName::updateOrCreate(
                    ['catalog_type' => $type, 'catalog_id' => $row->id],
                    ['sinhala_name' => $sinhala]
                );
                $created++;
            }
        }

        $this->info("Populated {$created} POS Sinhala label name(s).");

        return self::SUCCESS;
    }
}
