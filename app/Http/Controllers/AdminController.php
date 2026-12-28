<?php

namespace App\Http\Controllers;

use App\Models\AcceptedOrder;
use App\Models\CollectionGalleryItem;
use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\CustomSection;
use App\Models\HeroBanner;
use App\Models\Order;
use App\Models\Perfume;
use App\Models\PosProductSinhalaName;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Toy;
use App\Models\User;
use App\Services\DatabaseSwitcherService;
use App\Services\ExpiryAlertService;
use App\Services\SinhalaLabelTranslator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private const CATALOG_MODELS = [
        'foods' => Product::class,
        'perfumes' => Perfume::class,
        'toys' => Toy::class,
        'cosmetics' => Cosmetic::class,
    ];

    private const POS_SINHALA_TYPE_MAP = [
        'foods' => 'product',
        'perfumes' => 'perfume',
        'toys' => 'toy',
        'cosmetics' => 'cosmetic',
    ];

    private const ORDER_STATUSES = [
        'pending',
        'verified',
        'processing',
        'shipped',
        'delivered',
        'cancelled',
    ];

    public function index(Request $request, ExpiryAlertService $expiryService, DatabaseSwitcherService $dbSwitcher)
    {
        $foods = Product::latest('id')->get();
        $perfumes = Perfume::latest('id')->get();
        $toys = Toy::latest('id')->get();
        $cosmetics = Cosmetic::latest('id')->get();
        $customSections = CustomSection::with(['products' => fn ($q) => $q->latest('id')])
            ->orderBy('id')
            ->get();

        $customProductsAll = $customSections->pluck('products')->flatten(1);
        $totalProducts = $foods->count() + $perfumes->count() + $toys->count() + $cosmetics->count() + $customProductsAll->count();
        $outOfStockCount = collect([$foods, $perfumes, $toys, $cosmetics, $customProductsAll])
            ->flatten(1)
            ->where('quantity', '<=', 0)
            ->count();

        $orders = Order::whereNotIn('status', ['delivered', 'cancelled'])->latest('id')->get();
        $totalOrders = $orders->count();
        $pendingOrders = $orders->where('status', 'pending')->count();

        $completedOrders = AcceptedOrder::latest('completed_at')->latest('id')->get();
        $totalCompletedOrders = $completedOrders->count();

        $cancelledOrders = Order::where('status', 'cancelled')->latest('cancelled_at')->latest('id')->get();
        $totalCancelledOrders = $cancelledOrders->count();

        $customers = User::where('role', '!=', User::ROLE_SUPERADMIN)
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->latest('id')
            ->get();
        $totalUsers = $customers->count();

        $banners = HeroBanner::orderBy('slot')->get()->keyBy('slot');
        $galleryItems = CollectionGalleryItem::orderBy('row_number')->orderBy('sort_order')->orderBy('id')->get();
        $snowflakesEnabled = SiteSetting::getBool('christmas_snowflakes', false);
        $halloweenEnabled = SiteSetting::getBool('halloween_theme', false);
        $newYearEnabled = SiteSetting::getBool('new_year_theme', false);
        $aboutImages = [
            'about_hero_image' => SiteSetting::getValue('about_hero_image', 'storage/banners/banner-1.jpg'),
            'about_gallery_1' => SiteSetting::getValue('about_gallery_1', 'images/WhatsApp Image 2025-06-07 at 11.03.51 AM.jpeg'),
            'about_gallery_2' => SiteSetting::getValue('about_gallery_2', 'images/image.png'),
            'about_gallery_3' => SiteSetting::getValue('about_gallery_3', 'images/IMG_1757.jpg'),
        ];
        $activeTab = $request->query('tab', 'foods');
        $orderStatuses = self::ORDER_STATUSES;
        $expiringProducts = $expiryService->getExpiringProducts();
        $expiringCount = $expiringProducts->count();
        $activeDatabase = $dbSwitcher->getActiveDatabase();
        $secondaryDbStats = $dbSwitcher->getSecondaryStats();
        $sinhalaLabelNames = PosProductSinhalaName::query()
            ->get(['catalog_type', 'catalog_id', 'sinhala_name'])
            ->mapWithKeys(fn ($row) => ["{$row->catalog_type}-{$row->catalog_id}" => $row->sinhala_name])
            ->all();

        return view('admin.dashboard', compact(
            'foods',
            'perfumes',
            'toys',
            'cosmetics',
            'customSections',
            'totalProducts',
            'outOfStockCount',
            'orders',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalCompletedOrders',
            'cancelledOrders',
            'totalCancelledOrders',
            'customers',
            'totalUsers',
            'banners',
            'galleryItems',
            'snowflakesEnabled',
            'halloweenEnabled',
            'newYearEnabled',
            'aboutImages',
            'activeTab',
            'orderStatuses',
            'expiringProducts',
            'expiringCount',
            'activeDatabase',
            'secondaryDbStats',
            'sinhalaLabelNames',
        ));
    }

    public function storeCatalogItem(Request $request, string $type)
    {
        $modelClass = $this->resolveCatalogModel($type);
        $table = (new $modelClass())->getTable();

        $validated = $request->validate([
            'product_code' => ['required', 'string', 'max:50', Rule::unique($table, 'product_code')],
            'category' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'sinhala_name' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:120'],
            'origin' => ['nullable', 'string', 'max:80'],
            'size_weight' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'manufacture_date' => ['nullable', 'date'],
            'expire_date' => ['nullable', 'date', 'after_or_equal:manufacture_date'],
            'image_1' => ['required', 'image', 'max:4096'],
            'image_2' => ['nullable', 'image', 'max:4096'],
            'image_3' => ['nullable', 'image', 'max:4096'],
            'image_4' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = collect($validated)->except(['sinhala_name', 'image_1', 'image_2', 'image_3', 'image_4'])->toArray();

        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $col) {
            if ($request->hasFile($col)) {
                $data[$col] = $request->file($col)->store('products', 'public');
            }
        }

        $item = $modelClass::create($data);
        $this->syncPosSinhalaName(
            self::POS_SINHALA_TYPE_MAP[$type] ?? 'product',
            $item->id,
            $item->name,
            $validated['sinhala_name'] ?? null,
            true
        );
        $this->notifyIfExpiringSoon($data['expire_date'] ?? null);

        return redirect()->route('admin.dashboard', ['tab' => $type])
            ->with('success', "{$item->name} added successfully.");
    }

    public function updateCatalogItem(Request $request, string $type, int $id)
    {
        $modelClass = $this->resolveCatalogModel($type);
        $item = $modelClass::findOrFail($id);
        $table = $item->getTable();

        $validated = $request->validate([
            'product_code' => ['required', 'string', 'max:50', Rule::unique($table, 'product_code')->ignore($item->id)],
            'category' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'sinhala_name' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:120'],
            'origin' => ['nullable', 'string', 'max:80'],
            'size_weight' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'manufacture_date' => ['nullable', 'date'],
            'expire_date' => ['nullable', 'date', 'after_or_equal:manufacture_date'],
            'image_1' => ['nullable', 'image', 'max:4096'],
            'image_2' => ['nullable', 'image', 'max:4096'],
            'image_3' => ['nullable', 'image', 'max:4096'],
            'image_4' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = collect($validated)->except(['sinhala_name', 'image_1', 'image_2', 'image_3', 'image_4'])->toArray();

        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $col) {
            if ($col !== 'image_1' && $request->boolean("remove_{$col}")) {
                $data[$col] = null;
            }
            if ($request->hasFile($col)) {
                $data[$col] = $request->file($col)->store('products', 'public');
            }
        }

        $item->update($data);
        $this->syncPosSinhalaName(
            self::POS_SINHALA_TYPE_MAP[$type] ?? 'product',
            $item->id,
            $item->name,
            $validated['sinhala_name'] ?? null,
            false
        );
        $this->notifyIfExpiringSoon($data['expire_date'] ?? null);

        return redirect()->route('admin.dashboard', ['tab' => $type])
            ->with('success', "{$item->name} updated successfully.");
    }

    public function destroyCatalogItem(string $type, int $id)
    {
        $modelClass = $this->resolveCatalogModel($type);
        $item = $modelClass::findOrFail($id);
        $name = $item->name;
        PosProductSinhalaName::where('catalog_type', self::POS_SINHALA_TYPE_MAP[$type] ?? 'product')
            ->where('catalog_id', $item->id)
            ->delete();
        $item->delete();

        return redirect()->route('admin.dashboard', ['tab' => $type])
            ->with('success', "{$name} deleted successfully.");
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::ORDER_STATUSES)],
            'cancellation_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $isCancelled = $validated['status'] === 'cancelled';
        $reason = $isCancelled ? trim((string) ($validated['cancellation_reason'] ?? '')) : null;

        $order->update([
            'status' => $validated['status'],
            'cancellation_reason' => $isCancelled ? ($reason !== '' ? $reason : null) : null,
            'cancelled_at' => $isCancelled ? ($order->cancelled_at ?? now()) : null,
        ]);

        if ($validated['status'] === 'delivered') {
            AcceptedOrder::recordFromOrder($order->fresh(), 'admin');

            return redirect()->route('admin.dashboard', ['tab' => 'completed_orders'])
                ->with('success', "Order {$order->order_number} marked as delivered and moved to Completed Orders.");
        }

        $message = $isCancelled
            ? "Order {$order->order_number} cancelled and moved to Cancelled Orders."
            : "Order {$order->order_number} status updated to {$validated['status']}.";

        return redirect()->route('admin.dashboard', ['tab' => $isCancelled ? 'cancelled_orders' : 'orders'])
            ->with('success', $message);
    }

    public function destroyCompletedOrder(AcceptedOrder $acceptedOrder)
    {
        $orderNumber = $acceptedOrder->order_number;
        $acceptedOrder->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'completed_orders'])
            ->with('success', "Completed order {$orderNumber} removed.");
    }

    public function destroyOrder(Order $order)
    {
        $number = $order->order_number;
        if ($order->receipt_image) {
            Storage::disk('local')->delete($order->receipt_image);
            Storage::disk('public')->delete($order->receipt_image);
        }
        $order->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'orders'])
            ->with('success', "Order {$number} deleted.");
    }

    public function updateCustomer(Request $request, User $user)
    {
        abort_if($user->isSuperAdminAccount() || $user->isAdmin() || $user->isProtectedPrimaryAdmin(), 403, 'Cannot modify admin accounts here.');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->boolean('remove_photo') && $user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
            $user->profile_photo_path = null;
        }

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            $user->profile_photo_path = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user->save();

        return redirect()->route('admin.dashboard', ['tab' => 'customers'])
            ->with('success', "Customer {$user->name} updated successfully.");
    }

    public function toggleUserRole(Request $request, User $user)
    {
        abort_if($user->isSuperAdminAccount(), 403, 'Cannot modify superadmin accounts.');

        if ($user->isProtectedPrimaryAdmin()) {
            return redirect()->route('admin.dashboard', ['tab' => 'customers'])
                ->with('error', 'The primary admin account (' . $user->email . ') is protected and cannot be changed to Customer.');
        }

        if ($user->id === $request->user()?->id) {
            return redirect()->route('admin.dashboard', ['tab' => 'customers'])
                ->with('error', 'You cannot change your own role while logged in as admin.');
        }

        $newRole = $user->isAdmin() ? User::ROLE_USER : User::ROLE_ADMIN;
        $user->role = $newRole;
        if ($newRole === User::ROLE_USER) {
            $user->can_access_pos = false;
        }
        $user->save();

        $roleLabel = $newRole === User::ROLE_ADMIN ? 'Admin' : 'Customer';

        return redirect()->route('admin.dashboard', ['tab' => 'customers'])
            ->with('success', "{$user->name} role changed to {$roleLabel}.");
    }

    public function togglePosAccess(Request $request, User $user)
    {
        abort_unless($request->user()?->isPrimaryPosAdmin(), 403, 'Only the primary admin can manage POS access.');
        abort_if($user->isSuperAdminAccount(), 403, 'Cannot modify superadmin accounts.');

        if (! $user->isAdmin()) {
            return redirect()->route('admin.dashboard', ['tab' => 'customers'])
                ->with('error', 'Only admin accounts can be granted POS access.');
        }

        if ($user->isPrimaryPosAdmin()) {
            return redirect()->route('admin.dashboard', ['tab' => 'customers'])
                ->with('error', 'Primary admin POS access cannot be revoked.');
        }

        $user->can_access_pos = ! (bool) $user->can_access_pos;
        $user->save();

        $statusLabel = $user->can_access_pos ? 'granted' : 'revoked';

        return redirect()->route('admin.dashboard', ['tab' => 'customers'])
            ->with('success', "POS access {$statusLabel} for {$user->name}.");
    }

    public function destroyCustomer(User $user)
    {
        abort_if($user->isSuperAdminAccount() || $user->isAdmin() || $user->isProtectedPrimaryAdmin(), 403, 'Cannot delete admin accounts.');

        $name = $user->name;
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }
        $user->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'customers'])
            ->with('success', "Customer {$name} deleted.");
    }

    public function updateBanner(Request $request, int $slot)
    {
        abort_unless($slot >= 1 && $slot <= 4, 404);

        $banner = HeroBanner::where('slot', $slot)->first();

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'image' => [$banner ? 'nullable' : 'required', 'image', 'max:5120'],
            'mobile_image' => ['nullable', 'image', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $banner?->image_path ?? 'products/it-1001-1.jpg';
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('banners', 'public');
        }

        $mobileImagePath = $banner?->mobile_image_path;
        if ($request->hasFile('mobile_image')) {
            $mobileImagePath = $request->file('mobile_image')->store('banners', 'public');
        }

        HeroBanner::updateOrCreate(
            ['slot' => $slot],
            [
                'title' => $validated['title'] ?? null,
                'link_url' => null,
                'image_path' => $imagePath,
                'mobile_image_path' => $mobileImagePath,
                'is_active' => $request->boolean('is_active'),
            ]
        );

        return redirect()->route('admin.dashboard', ['tab' => 'overview'])
            ->with('success', "Hero Banner Slide {$slot} updated successfully.");
    }

    public function toggleSnowflakes(Request $request)
    {
        $enabled = $request->boolean('enabled');
        SiteSetting::setBool('christmas_snowflakes', $enabled);

        return redirect()->route('admin.dashboard', ['tab' => 'overview'])
            ->with('success', $enabled ? 'Christmas snowflakes enabled on the storefront.' : 'Christmas snowflakes disabled.');
    }

    public function toggleHalloween(Request $request)
    {
        $enabled = $request->boolean('enabled');
        SiteSetting::setBool('halloween_theme', $enabled);

        return redirect()->route('admin.dashboard', ['tab' => 'overview'])
            ->with('success', $enabled ? 'Halloween theme enabled on the storefront.' : 'Halloween theme disabled.');
    }

    public function toggleNewYear(Request $request)
    {
        $enabled = $request->boolean('enabled');
        SiteSetting::setBool('new_year_theme', $enabled);

        return redirect()->route('admin.dashboard', ['tab' => 'overview'])
            ->with('success', $enabled ? 'Happy New Year theme enabled across the website.' : 'Happy New Year theme disabled.');
    }

    public function toggleDatabase(Request $request, DatabaseSwitcherService $dbSwitcher)
    {
        $target = $request->input('database') === DatabaseSwitcherService::DB2
            ? DatabaseSwitcherService::DB2
            : DatabaseSwitcherService::DB1;

        $dbSwitcher->switchTo($target);

        $message = $target === DatabaseSwitcherService::DB2
            ? 'Switched to Database 2 (Clean Catalog — all products removed, users & orders preserved). Database 1 remains protected.'
            : 'Switched back to Database 1 (Primary Protected Database).';

        return redirect()->route('admin.dashboard', ['tab' => $request->input('tab', 'foods')])
            ->with('success', $message);
    }

    public function syncSecondaryDatabase(Request $request, DatabaseSwitcherService $dbSwitcher)
    {
        $result = $dbSwitcher->syncSecondaryFromPrimary();

        return redirect()->route('admin.dashboard', ['tab' => $request->input('tab', 'foods')])
            ->with('success', "Database 2 re-synced from Database 1 ({$result['copied_tables']} tables copied, {$result['emptied_product_tables']} product tables cleared). Database 1 remains untouched.");
    }

    public function updateAboutImages(Request $request)
    {
        $keys = ['about_hero_image', 'about_gallery_1', 'about_gallery_2', 'about_gallery_3'];

        $rules = [];
        foreach ($keys as $key) {
            $rules[$key] = ['nullable', 'image', 'max:5120'];
        }
        $request->validate($rules);

        $updated = 0;
        foreach ($keys as $key) {
            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('about', 'public');
                SiteSetting::setValue($key, 'storage/' . $path);
                $updated++;
            }
        }

        return redirect()->route('admin.dashboard', ['tab' => 'overview'])
            ->with('success', $updated > 0 ? 'About Us page images updated successfully.' : 'No new images selected.');
    }

    public function storeGalleryItem(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'row_number' => ['nullable', 'in:1,2'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['required', 'image', 'max:4096'],
        ]);

        if (! empty($validated['row_number'])) {
            $rowNumber = (int) $validated['row_number'];
        } else {
            $row1Count = CollectionGalleryItem::where('row_number', 1)->count();
            $row2Count = CollectionGalleryItem::where('row_number', 2)->count();
            $rowNumber = $row1Count <= $row2Count ? 1 : 2;
        }

        $nextOrder = (int) CollectionGalleryItem::where('row_number', $rowNumber)->max('sort_order') + 1;

        $path = $request->file('image')->store('products', 'public');

        $item = CollectionGalleryItem::create([
            'label' => $validated['label'],
            'row_number' => $rowNumber,
            'sort_order' => (int) ($validated['sort_order'] ?? $nextOrder),
            'image_path' => $path,
            'is_active' => true,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'gallery'])
            ->with('success', "Gallery tile \"{$item->label}\" added.");
    }

    public function updateGalleryItem(Request $request, CollectionGalleryItem $galleryItem)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'row_number' => ['nullable', 'in:1,2'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = $galleryItem->image_path;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $galleryItem->update([
            'label' => $validated['label'],
            'row_number' => (int) ($validated['row_number'] ?? $galleryItem->row_number),
            'sort_order' => (int) ($validated['sort_order'] ?? $galleryItem->sort_order),
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'gallery'])
            ->with('success', "Gallery tile \"{$galleryItem->label}\" updated.");
    }

    public function destroyGalleryItem(CollectionGalleryItem $galleryItem)
    {
        $label = $galleryItem->label;
        $galleryItem->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'gallery'])
            ->with('success', "Gallery tile \"{$label}\" deleted.");
    }

    public function storeCustomSection(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:200'],
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'category';
        $slug = $baseSlug;
        $counter = 2;
        while (CustomSection::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $section = CustomSection::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'links'])
            ->with('success', "Storefront link \"{$section->name}\" added to navigation.");
    }

    public function updateCustomSection(Request $request, CustomSection $section)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:200'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $section->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.dashboard', ['tab' => 'links'])
            ->with('success', "Storefront link \"{$section->name}\" updated.");
    }

    public function destroyCustomSection(CustomSection $section)
    {
        $name = $section->name;
        $section->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'links'])
            ->with('success', "Storefront link \"{$name}\" and its products deleted.");
    }

    public function storeCustomProduct(Request $request, CustomSection $section)
    {
        $data = $this->validateAndExtractCatalogData($request, 'custom_products');
        $data['custom_section_id'] = $section->id;

        $item = CustomProduct::create($data);
        $this->syncPosSinhalaName('custom', $item->id, $item->name, $request->input('sinhala_name'), true);
        $this->notifyIfExpiringSoon($data['expire_date'] ?? null);

        return redirect()->route('admin.dashboard', ['tab' => 'section-' . $section->id])
            ->with('success', "{$item->name} added to {$section->name}.");
    }

    public function updateCustomProduct(Request $request, CustomSection $section, CustomProduct $customProduct)
    {
        abort_unless($customProduct->custom_section_id === $section->id, 404);

        $data = $this->validateAndExtractCatalogData($request, 'custom_products', $customProduct->id);
        $customProduct->update($data);
        $this->syncPosSinhalaName('custom', $customProduct->id, $customProduct->name, $request->input('sinhala_name'), false);
        $this->notifyIfExpiringSoon($data['expire_date'] ?? null);

        return redirect()->route('admin.dashboard', ['tab' => 'section-' . $section->id])
            ->with('success', "{$customProduct->name} updated successfully.");
    }

    public function destroyCustomProduct(CustomSection $section, CustomProduct $customProduct)
    {
        abort_unless($customProduct->custom_section_id === $section->id, 404);

        $name = $customProduct->name;
        PosProductSinhalaName::where('catalog_type', 'custom')
            ->where('catalog_id', $customProduct->id)
            ->delete();
        $customProduct->delete();

        return redirect()->route('admin.dashboard', ['tab' => 'section-' . $section->id])
            ->with('success', "{$name} deleted successfully.");
    }

    private function validateAndExtractCatalogData(Request $request, string $table, ?int $ignoreId = null): array
    {
        $uniqueRule = Rule::unique($table, 'product_code');
        if ($ignoreId !== null) {
            $uniqueRule = $uniqueRule->ignore($ignoreId);
        }

        $validated = $request->validate([
            'product_code' => ['required', 'string', 'max:50', $uniqueRule],
            'category' => ['required', 'string', 'max:120'],
            'name' => ['required', 'string', 'max:255'],
            'sinhala_name' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:120'],
            'origin' => ['nullable', 'string', 'max:80'],
            'size_weight' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'manufacture_date' => ['nullable', 'date'],
            'expire_date' => ['nullable', 'date', 'after_or_equal:manufacture_date'],
            'image_1' => [$ignoreId === null ? 'required' : 'nullable', 'image', 'max:4096'],
            'image_2' => ['nullable', 'image', 'max:4096'],
            'image_3' => ['nullable', 'image', 'max:4096'],
            'image_4' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = collect($validated)->except(['sinhala_name', 'image_1', 'image_2', 'image_3', 'image_4'])->toArray();

        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $col) {
            if ($ignoreId !== null && $col !== 'image_1' && $request->boolean("remove_{$col}")) {
                $data[$col] = null;
            }
            if ($request->hasFile($col)) {
                $data[$col] = $request->file($col)->store('products', 'public');
            }
        }

        return $data;
    }

    public function sendExpiryAlertEmail(ExpiryAlertService $expiryService)
    {
        try {
            $count = $expiryService->sendEmailAlert();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('admin.dashboard', ['tab' => 'overview'])
                ->withErrors(['email' => 'Could not send expiry alert email. Check mail configuration.']);
        }

        $message = $count > 0
            ? "Expiry alert email sent for {$count} product(s)."
            : 'No products are expiring within 30 days.';

        return redirect()->route('admin.dashboard', ['tab' => 'overview'])
            ->with('success', $message);
    }

    private function notifyIfExpiringSoon(?string $expireDate): void
    {
        if (empty($expireDate)) {
            return;
        }

        if (Carbon::parse($expireDate)->lte(Carbon::today()->addDays(ExpiryAlertService::ALERT_DAYS))) {
            try {
                app(ExpiryAlertService::class)->sendEmailAlert();
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }

    private function syncPosSinhalaName(string $posType, int $catalogId, string $productName, ?string $inputSinhala, bool $isCreate): void
    {
        $clean = trim((string) $inputSinhala);
        if ($clean !== '') {
            PosProductSinhalaName::updateOrCreate(
                ['catalog_type' => $posType, 'catalog_id' => $catalogId],
                ['sinhala_name' => $clean]
            );
            return;
        }

        if ($isCreate) {
            $generated = app(SinhalaLabelTranslator::class)->generate($productName);
            if ($generated !== '') {
                PosProductSinhalaName::updateOrCreate(
                    ['catalog_type' => $posType, 'catalog_id' => $catalogId],
                    ['sinhala_name' => $generated]
                );
            }
        } else {
            PosProductSinhalaName::where('catalog_type', $posType)
                ->where('catalog_id', $catalogId)
                ->delete();
        }
    }

    private function resolveCatalogModel(string $type): string
    {
        abort_unless(isset(self::CATALOG_MODELS[$type]), 404);

        return self::CATALOG_MODELS[$type];
    }
}
