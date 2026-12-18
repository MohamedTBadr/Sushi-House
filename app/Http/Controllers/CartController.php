<?php

namespace App\Http\Controllers;

use App\Models\Catalog\Product;
use App\Models\Shopping\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $items->sum(fn ($item) => $item->totalPrice);

        return view('sushi_house.shopping_cart', compact('items', 'subtotal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|uuid|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::where('id', $data['product_id'])
            ->where('is_available', true)
            ->firstOrFail();

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $data['quantity']);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
            ]);
        }

        return redirect()->route('carts.index')->with('success', 'Added to cart.');
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->update(['quantity' => $data['quantity']]);

        return redirect()->route('carts.index')->with('success', 'Cart updated.');
    }

    public function destroy(string $id)
    {
        $cartItem = Cart::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();

        return redirect()->route('carts.index')->with('success', 'Item removed from cart.');
    }
}
