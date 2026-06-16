<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Consumer;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class AdminController extends Controller
{
    public function dashboard() {
        $farmers = Farmer::all();
        $consumers = Consumer::all();
        return view('admin', compact('farmers','consumers'));
    }

    public function deleteFarmer($id) {
        Farmer::findOrFail($id)->delete();
        return back()->with('success','Farmer deleted!');
    }

    public function deleteConsumer($id) {
        Consumer::findOrFail($id)->delete();
        return back()->with('success','Consumer deleted!');
    }

    

    public function messages() {
        $messages = ContactMessage::with(['consumer','farmer'])->latest()->get();
        return view('admin_messages', compact('messages'));
    }

}
