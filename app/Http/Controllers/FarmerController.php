<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\Order;
use App\Models\ProduceTracking;
use App\Models\ContactMessage;

class FarmerController extends Controller
{
    public function dashboard()
    {
        $farmerId = session('farmer_id');
        abort_unless($farmerId, 403);

        $products = Product::where('farmer_id', $farmerId)->get();
        $orders = Order::whereIn('product_id', $products->pluck('id'))
            ->with(['product', 'consumer'])
            ->latest()
            ->get();
        $messages = ContactMessage::conversationMessages()
            ->where('farmer_id', $farmerId)
            ->with('consumer')
            ->latest()
            ->get();

        return view('farmer', compact('products', 'orders', 'messages'));
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        Product::create([
            'farmer_id' => session('farmer_id'),
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    public function updateOrder(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed',
        ]);

        $order = Order::findOrFail($id);
        abort_unless($order->product && $order->product->farmer_id === session('farmer_id'), 403);

        $order->status = $request->status;
        $order->save();

        ProduceTracking::create([
            'order_id' => $order->id,
            'stage' => $request->status,
            'date' => now(),
        ]);

        return back()->with('success', 'Order updated and tracking recorded!');
    }

    public function messages()
    {
        $farmerId = session('farmer_id');
        abort_unless($farmerId, 403);

        $messages = ContactMessage::conversationMessages()
            ->where('farmer_id', $farmerId)
            ->with('consumer')
            ->latest()
            ->get();

        return view('farmer_messages', compact('messages'));
    }
}
