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
    
public function dashboard() {
    $farmerId = session('farmer_id');
    $products = Product::where('farmer_id',$farmerId)->get();
    $orders = Order::whereIn('product_id',$products->pluck('id'))->get();
    $messages = ContactMessage::where('farmer_id',$farmerId)
                              ->with('consumer')
                              ->latest()
                              ->get();

    return view('farmer', compact('products','orders','messages'));
}


    public function addProduct(Request $request) {
        Product::create([
            'farmer_id'=>session('farmer_id'),
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'quantity'=>$request->quantity
        ]);
        return back()->with('success','Product added successfully!');
    }
    

    public function updateOrder(Request $request, $id) {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        // Add tracking record
        ProduceTracking::create([
            'order_id' => $order->id,
            'stage' => $request->status, // harvested/packed/shipped/delivered
            'date' => now(),
        ]);

        return back()->with('success','Order updated and tracking recorded!');
    }

    

    public function messages() {
        $farmerId = session('farmer_id');
        $messages = ContactMessage::where('farmer_id',$farmerId)->with('consumer')->get();
        return view('farmer_messages', compact('messages'));
    }


}
