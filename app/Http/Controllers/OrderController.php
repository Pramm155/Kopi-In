<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    /**
     * Show checkout form.
     */
    public function checkout()
    {
        $cart = session('cart', []);
        
        if(empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('order.checkout', compact('cart', 'total'));
    }

    /**
     * Process order.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|string|max:10',
            'notes' => 'nullable|string',
        ]);
        
        $cart = session('cart', []);
        
        if(empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }
        
        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Create order
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_amount' => $total,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);
        
        // Create order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }
        
        // Clear cart
        session()->forget('cart');
        
        return redirect()->route('order.success', $order->order_code)
                         ->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Show order success page.
     */
    public function success($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        return view('order.success', compact('order'));
    }

    /**
     * Show order details.
     */
    public function show($orderCode)
    {
        $order = Order::with('orderItems.menu.category')
                     ->where('order_code', $orderCode)
                     ->firstOrFail();
        
        return view('order.show', compact('order'));
    }
}