<?php

namespace App\Http\Controllers;

use App\Models\Shopping\Cart;
use App\Models\Order\Order;
use App\Models\Order\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('user_id', Auth::id());

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('sushi_house.my_account', compact('orders'));
    }

    public function create()
    {
        $items = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('carts.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = $items->sum(fn ($item) => $item->totalPrice);

        return view('sushi_house.checkout', compact('items', 'subtotal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'address' => 'required|string|max:500',
            'payment_method' => 'nullable|string|in:cash_on_delivery',
        ]);

        $items = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('carts.index')->with('error', 'Your cart is empty.');
        }

        foreach ($items as $item) {
            if (!$item->product || !$item->product->is_available) {
                return redirect()->route('carts.index')
                    ->with('error', 'One or more products in your cart are unavailable.');
            }
        }

        $order = DB::transaction(function () use ($items, $data) {
            $total = $items->sum(fn ($item) => $item->quantity * $item->product->price);

            $order = Order::create([
                'user_id' => Auth::id(),
                'address' => $data['address'],
                'status' => 'pending',
                'payment_method' => $data['payment_method'] ?? 'cash_on_delivery',
                'payment_status' => 'pending',
                'total' => $total,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'total' => $item->quantity * $item->product->price,
                ]);
            }

            Cart::where('user_id', Auth::id())->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order placed successfully.');
    }

    public function show(string $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        return view('sushi_house.order_tracking', compact('order'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'status' => 'sometimes|string|in:pending,preparing,out_for_delivery,delivered,cancelled',
            'payment_status' => 'sometimes|string|in:pending,paid,failed',
        ]);

        $order = Order::findOrFail($id);
        $order->update($data);

        return back()->with('success', 'Order updated.');
    }

    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }
}
