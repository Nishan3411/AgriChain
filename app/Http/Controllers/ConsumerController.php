<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Session;
use App\Models\ContactMessage;

class ConsumerController extends Controller
{
    public function dashboard() {
        $products = Product::all();
        $orders = Order::where('consumer_id',session('consumer_id'))->get();
        return view('consumer', compact('products','orders'));
    }

    public function placeOrder($id) {
        Order::create([
            'consumer_id'=>session('consumer_id'),
            'product_id'=>$id,
            'status'=>'pending'
        ]);
        return back()->with('success','Order placed successfully!');
    }

    public function trackOrder($id) {
        $order = Order::with('tracking')->findOrFail($id);
        return view('tracking', compact('order'));
    }

    public function contactFarmer(Request $request, $orderId) {
    $order = Order::with('product')->findOrFail($orderId);

    ContactMessage::create([
        'consumer_id' => session('consumer_id'),
        'farmer_id' => $order->product->farmer_id,
        'message' => $request->message,
    ]);

        return back()->with('success','Message sent to farmer!');
    }
    public function checkout($id) {
    $product = Product::findOrFail($id);
    return view('payment', compact('product'));
}

public function processPayment(Request $request, $id) {
    $request->validate([
        'payment_method' => 'required',
    ]);

    $product = Product::findOrFail($id);

    // Create order after payment success (for now we simulate payment success)
    Order::create([
        'consumer_id' => session('consumer_id'),
        'product_id' => $product->id,
        'status' => 'pending',
    ]);

    return redirect()->route('consumer.dashboard')->with('success', 'Payment successful! Order placed.');
}
}
