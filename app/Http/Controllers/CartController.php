<?php

namespace App\Http\Controllers;

use App\Models\Cosmetic;
use App\Models\CustomProduct;
use App\Models\Perfume;
use App\Models\Product;
use App\Models\Toy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $giftBoxes = session('gift_boxes', []);
        $totalCount = collect($cart)->sum('quantity') + count($giftBoxes);
        $subtotal = collect($cart)->sum(fn ($item) => $item['price'] * $item['quantity'])
            + collect($giftBoxes)->sum('total_price');

        return view('cart.index', compact('cart', 'giftBoxes', 'totalCount', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        return $this->addModelToCart($request, $product, (string) $product->id, 'product');
    }

    public function addItem(Request $request, string $type, int $id)
    {
        $model = match ($type) {
            'perfume' => Perfume::findOrFail($id),
            'toy' => Toy::findOrFail($id),
            'cosmetic' => Cosmetic::findOrFail($id),
            'custom' => CustomProduct::findOrFail($id),
            default => abort(404),
        };

        return $this->addModelToCart($request, $model, "{$type}-{$model->id}", $type);
    }

    private function addModelToCart(Request $request, Model $item, string $cartKey, string $type)
    {
        if ($item->quantity <= 0) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This item is currently out of stock.'], 422);
            }

            return back()->with('error', 'This item is currently out of stock.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $qtyToAdd = (int) ($validated['quantity'] ?? 1);
        $cart = session('cart', []);

        $currentQty = $cart[$cartKey]['quantity'] ?? 0;

        if ($currentQty >= (int) $item->quantity) {
            $msg = "Maximum stock reached ({$item->quantity} available in stock).";

            return $request->expectsJson()
                ? response()->json(['message' => $msg, 'type' => 'error'], 422)
                : back()->with('error', $msg);
        }

        if ($currentQty + $qtyToAdd > (int) $item->quantity) {
            $remaining = (int) $item->quantity - $currentQty;
            $msg = "Only {$remaining} more can be added ({$item->quantity} total in stock).";

            return $request->expectsJson()
                ? response()->json(['message' => $msg, 'type' => 'error'], 422)
                : back()->with('error', $msg);
        }

        $newQty = $currentQty + $qtyToAdd;

        $cart[$cartKey] = [
            'id' => $item->id,
            'type' => $type,
            'product_code' => $item->product_code,
            'name' => $item->name,
            'brand' => $item->brand,
            'size_weight' => $item->size_weight,
            'origin' => $item->origin,
            'price' => (float) $item->selling_price,
            'image' => $item->image_1,
            'max_quantity' => (int) $item->quantity,
            'quantity' => $newQty,
        ];

        session(['cart' => $cart]);

        $totalCount = collect($cart)->sum('quantity');
        $subtotal = collect($cart)->sum(fn ($entry) => $entry['price'] * $entry['quantity']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$item->name} added to cart!",
                'cart_count' => $totalCount,
                'subtotal' => $subtotal,
                'item' => [
                    'name' => $item->name,
                    'image' => asset('storage/' . $item->image_1),
                    'qty' => $qtyToAdd,
                    'price' => number_format($item->selling_price, 2),
                ],
            ]);
        }

        return back()->with('success', "{$item->name} added to cart!");
    }

    public function update(Request $request, string $key)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $cart = session('cart', []);

        if (isset($cart[$key])) {
            $qty = (int) $validated['quantity'];
            if ($qty <= 0) {
                unset($cart[$key]);
            } else {
                $maxQty = (int) ($cart[$key]['max_quantity'] ?? $qty);
                $cart[$key]['quantity'] = min($qty, $maxQty);
            }
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function removeGiftBox(string $uid)
    {
        $giftBoxes = session('gift_boxes', []);
        unset($giftBoxes[$uid]);
        session(['gift_boxes' => $giftBoxes]);

        return redirect()->route('cart.index')->with('success', 'Gift box removed from cart.');
    }

    public function clear()
    {
        session()->forget(['cart', 'gift_boxes', 'gift_box']);

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }
}
