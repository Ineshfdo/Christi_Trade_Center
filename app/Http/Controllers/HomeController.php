<?php

namespace App\Http\Controllers;

use App\Models\CollectionGalleryItem;
use App\Models\Cosmetic;
use App\Models\CustomSection;
use App\Models\HeroBanner;
use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function index()
    {
        $excludeIds = [];

        $italyProducts = $this->pickOriginProducts('Italy', 4, $excludeIds);
        $excludeIds = array_merge($excludeIds, $italyProducts->pluck('id')->all());

        $ukProducts = $this->pickOriginProducts('UK', 4, $excludeIds);

        // 2 rows total (4 Italy + 4 UK, with fallback to other origins if needed)
        $products = $italyProducts->concat($ukProducts);

        // 2 rows of Perfumes: 4 Women Fragrances + 4 Men Fragrances (Original Perfumes only), & 2 rows of Toys (8 Dolls & Plush)
        $womenPerfumes = Perfume::query()
            ->where('collection', 'Original Perfumes')
            ->where('category', 'Women Fragrances')
            ->orderByRaw('CASE WHEN quantity > 0 THEN 0 ELSE 1 END')
            ->latest('id')
            ->take(4)
            ->get();

        $menPerfumes = Perfume::query()
            ->where('collection', 'Original Perfumes')
            ->where('category', 'Men Fragrances')
            ->orderByRaw('CASE WHEN quantity > 0 THEN 0 ELSE 1 END')
            ->latest('id')
            ->take(4)
            ->get();

        $perfumes = $womenPerfumes->concat($menPerfumes);

        $toys = Toy::query()
            ->orderByRaw('CASE WHEN quantity > 0 THEN 0 ELSE 1 END')
            ->orderByRaw("CASE WHEN category = 'Dolls & Plush' THEN 0 ELSE 1 END")
            ->latest('id')
            ->take(8)
            ->get();

        $featuredCosmeticCodes = [
            'CS-2003',
            'CS-2006',
            'CS-2087',
            'CS-2089',
            'CS-2108',
            'CS-2109',
            'CS-2110',
            'CS-2112',
        ];
        $cosmeticMap = Cosmetic::query()
            ->whereIn('product_code', $featuredCosmeticCodes)
            ->get()
            ->keyBy('product_code');
        $cosmetics = collect($featuredCosmeticCodes)
            ->map(fn (string $code) => $cosmeticMap->get($code))
            ->filter()
            ->values();

        $heroBanners = HeroBanner::query()
            ->where('is_active', true)
            ->orderBy('slot')
            ->get();

        $galleryItems = CollectionGalleryItem::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $galleryRow1 = $galleryItems->where('row_number', 1)
            ->map(fn ($i) => ['src' => asset('storage/' . $i->image_path), 'label' => $i->label])
            ->values()
            ->all();

        $galleryRow2 = $galleryItems->where('row_number', 2)
            ->map(fn ($i) => ['src' => asset('storage/' . $i->image_path), 'label' => $i->label])
            ->values()
            ->all();

        $customSections = CustomSection::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->with(['products' => fn ($q) => $q
                ->orderByRaw('CASE WHEN quantity > 0 THEN 0 ELSE 1 END')
                ->orderBy('id')
                ->take(8),
            ])
            ->get()
            ->filter(fn (CustomSection $section) => $section->products->isNotEmpty())
            ->values();

        return view('index', compact('products', 'perfumes', 'toys', 'cosmetics', 'customSections', 'heroBanners', 'galleryRow1', 'galleryRow2'));
    }

    /**
     * Pick up to $limit products from $origin (prioritizing in-stock & distinct categories/images),
     * filling any shortfall from other origins not yet selected.
     */
    private function pickOriginProducts(string $origin, int $limit, array $excludeIds = []): Collection
    {
        $candidates = Product::query()
            ->where('origin', $origin)
            ->when(! empty($excludeIds), fn ($q) => $q->whereNotIn('id', $excludeIds))
            ->orderByRaw('CASE WHEN quantity > 0 THEN 0 ELSE 1 END')
            ->orderBy('id')
            ->get();

        // Pick one per category and avoid duplicate thumbnails first for a cleaner showcase
        $primary = collect();
        $usedCategories = [];
        $usedImages = [];

        foreach ($candidates as $item) {
            if ($primary->count() >= $limit) {
                break;
            }
            if (! in_array($item->category, $usedCategories, true) && ! in_array($item->image_1, $usedImages, true)) {
                $primary->push($item);
                $usedCategories[] = $item->category;
                $usedImages[] = $item->image_1;
            }
        }

        if ($primary->count() < $limit) {
            foreach ($candidates as $item) {
                if ($primary->count() >= $limit) {
                    break;
                }
                if (! $primary->contains('id', $item->id)) {
                    $primary->push($item);
                }
            }
        }

        $remaining = $limit - $primary->count();
        if ($remaining <= 0) {
            return $primary;
        }

        $usedIds = array_merge($excludeIds, $primary->pluck('id')->all());

        $fallback = Product::query()
            ->when(! empty($usedIds), fn ($q) => $q->whereNotIn('id', $usedIds))
            ->orderByRaw('CASE WHEN quantity > 0 THEN 0 ELSE 1 END')
            ->orderBy('id')
            ->take($remaining)
            ->get();

        return $primary->concat($fallback);
    }
}
