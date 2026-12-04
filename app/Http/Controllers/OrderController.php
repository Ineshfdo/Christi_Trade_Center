<?php

namespace App\Http\Controllers;

use App\Mail\OrderSummaryMail;
use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\Order;
use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function create()
    {
        $cart = session('cart', []);
        $giftBoxes = session('gift_boxes', []);

        if (empty($cart) && empty($giftBoxes)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $totalCount = collect($cart)->sum('quantity') + count($giftBoxes);
        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity'])
            + collect($giftBoxes)->sum('total_price');

        return view('orders.create', compact('cart', 'giftBoxes', 'totalCount', 'subtotal'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        $giftBoxes = session('gift_boxes', []);

        if (empty($cart) && empty($giftBoxes)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'receipt_image' => ['required', 'image', 'max:4096'],
        ]);

        $receiptPath = $request->file('receipt_image')->store('receipts', 'local');

        try {
            $order = DB::transaction(function () use ($validated, $cart, $giftBoxes, $receiptPath) {
                $orderItems = [];
                $subtotal = 0.0;

                foreach ($cart as $item) {
                    $type = $item['type'] ?? 'product';
                    $modelClass = $this->resolveCatalogModel($type);
                    $model = $modelClass::where('id', $item['id'])->lockForUpdate()->first();
                    $qty = (int) ($item['quantity'] ?? 0);

                    if (! $model || $qty < 1 || $model->quantity < $qty) {
                        throw ValidationException::withMessages([
                            'cart' => ($model?->name ?? $item['name'] ?? 'An item') . ' does not have enough stock available.',
                        ]);
                    }

                    $unitPrice = (float) $model->selling_price;
                    $subtotal += $unitPrice * $qty;
                    $model->decrement('quantity', $qty);

                    $orderItems[] = [
                        'id' => $model->id,
                        'type' => $type,
                        'product_code' => $model->product_code,
                        'name' => $model->name,
                        'brand' => $model->brand,
                        'size_weight' => $model->size_weight,
                        'origin' => $model->origin,
                        'price' => $unitPrice,
                        'image' => $model->image_1,
                        'quantity' => $qty,
                    ];
                }

                foreach ($giftBoxes as $box) {
                    $verifiedBoxItems = [];
                    $itemsTotal = 0.0;

                    foreach ($box['items'] ?? [] as $bItem) {
                        $type = $bItem['type'] ?? 'product';
                        $modelClass = $this->resolveCatalogModel($type);
                        $model = $modelClass::where('id', $bItem['id'])->lockForUpdate()->first();
                        $qty = (int) ($bItem['quantity'] ?? 0);

                        if (! $model || $qty < 1 || $model->quantity < $qty) {
                            throw ValidationException::withMessages([
                                'cart' => ($model?->name ?? $bItem['name'] ?? 'A gift box item') . ' does not have enough stock available.',
                            ]);
                        }

                        $unitPrice = (float) $model->selling_price;
                        $itemsTotal += $unitPrice * $qty;
                        $model->decrement('quantity', $qty);

                        $verifiedBoxItems[] = [
                            'id' => $model->id,
                            'type' => $type,
                            'product_code' => $model->product_code,
                            'name' => $model->name,
                            'brand' => $model->brand,
                            'size_weight' => $model->size_weight,
                            'origin' => $model->origin,
                            'price' => $unitPrice,
                            'image' => $model->image_1,
                            'quantity' => $qty,
                        ];
                    }

                    $size = $box['size'] ?? 'small';
                    $packagingPrice = GiftBoxController::SIZE_PRICES[$size] ?? GiftBoxController::SIZE_PRICES['small'];
                    $decorated = ! empty($box['decorated']);
                    $decorationPrice = $decorated ? GiftBoxController::DECORATION_PRICE : 0.0;
                    $boxTotal = $itemsTotal + $packagingPrice + $decorationPrice;
                    $subtotal += $boxTotal;

                    $pkg = ($box['packaging'] ?? 'box') === 'box' ? 'Gift Box' : 'Gift Bag';
                    $dec = $decorated ? 'Decorated' : 'No Decoration';
                    $box['items'] = $verifiedBoxItems;
                    $box['items_total'] = $itemsTotal;
                    $box['packaging_price'] = $packagingPrice;
                    $box['decoration_price'] = $decorationPrice;
                    $box['total_price'] = $boxTotal;

                    $orderItems[] = [
                        'id' => null,
                        'name' => "Custom {$pkg} (" . ucfirst($size) . ", {$dec})",
                        'quantity' => 1,
                        'price' => $boxTotal,
                        'gift_box' => $box,
                    ];
                }

                return Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(6)),
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'customer_email' => $validated['customer_email'] ?? null,
                    'shipping_address' => $validated['shipping_address'],
                    'city' => $validated['city'] ?? null,
                    'total_amount' => $subtotal,
                    'payment_method' => 'bank_transfer',
                    'receipt_image' => $receiptPath,
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                    'items' => $orderItems,
                ]);
            });
        } catch (ValidationException $e) {
            Storage::disk('local')->delete($receiptPath);
            throw $e;
        }

        session()->forget(['cart', 'gift_boxes', 'gift_box']);

        try {
            $storeEmail = config('mail.from.address') ?: 'ctcsrilanka1966@gmail.com';
            Mail::to($storeEmail)->send(new OrderSummaryMail($order));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed successfully! We will verify your bank receipt shortly.');
    }

    public function show(Order $order)
    {
        $this->authorizeOrderAccess($order);

        return view('orders.show', compact('order'));
    }

    public function receipt(Order $order)
    {
        $this->authorizeOrderAccess($order);
        abort_unless($order->receipt_image, 404);

        if (Storage::disk('local')->exists($order->receipt_image)) {
            return Storage::disk('local')->response($order->receipt_image);
        }

        if (Storage::disk('public')->exists($order->receipt_image)) {
            return Storage::disk('public')->response($order->receipt_image);
        }

        abort(404);
    }

    private function authorizeOrderAccess(Order $order): void
    {
        $user = auth()->user();
        abort_unless(
            $user && ($order->user_id === $user->id || $user->isAdmin()),
            403
        );
    }

    private function resolveCatalogModel(string $type): string
    {
        return match ($type) {
            'perfume' => Perfume::class,
            'toy' => Toy::class,
            'cosmetic' => Cosmetic::class,
            'custom' => CustomProduct::class,
            default => Product::class,
        };
    }
}
