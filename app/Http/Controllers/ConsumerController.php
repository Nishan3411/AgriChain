<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\ContactMessage;

class ConsumerController extends Controller
{
    public function dashboard()
    {
        $consumerId = session('consumer_id');
        abort_unless($consumerId, 403);

        $products = Product::with('farmer')->latest()->get();
        $orders = Order::where('consumer_id', $consumerId)
            ->with('product.farmer')
            ->latest()
            ->get();

        return view('consumer', compact('products', 'orders'));
    }

    public function placeOrder($id)
    {
        abort_unless(session('consumer_id'), 403);

        Order::create([
            'consumer_id' => session('consumer_id'),
            'product_id' => $id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Order placed successfully!');
    }

    public function trackOrder($id)
    {
        $order = Order::with('tracking')->findOrFail($id);
        abort_unless($order->consumer_id === session('consumer_id'), 403);

        return view('tracking', compact('order'));
    }

    public function contactFarmer(Request $request, $orderId)
    {
        $request->validate([
            'message' => 'required|string|min:3|max:2000',
        ]);

        $order = Order::with('product')->findOrFail($orderId);
        abort_unless($order->consumer_id === session('consumer_id'), 403);

        ContactMessage::create([
            'consumer_id' => session('consumer_id'),
            'farmer_id' => $order->product->farmer_id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent to farmer!');
    }

    public function checkout($id)
    {
        abort_unless(session('consumer_id'), 403);

        $product = Product::with('farmer')->findOrFail($id);
        return view('payment', compact('product'));
    }

    public function processPayment(Request $request, $id)
    {
        abort_unless(session('consumer_id'), 403);

        $request->validate([
            'payment_method' => 'required|string|in:cash,card,upi,bank',
        ]);

        $product = Product::findOrFail($id);

        Order::create([
            'consumer_id' => session('consumer_id'),
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        return redirect()->route('consumer.dashboard')->with('success', 'Payment successful! Order placed.');
    }
}
