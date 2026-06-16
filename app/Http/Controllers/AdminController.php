<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Consumer;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class AdminController extends Controller
{
    public function dashboard()
    {
        abort_unless(session('admin_id'), 403);

        $farmers = Farmer::all();
        $consumers = Consumer::all();
        return view('admin', compact('farmers', 'consumers'));
    }

    public function deleteFarmer($id)
    {
        abort_unless(session('admin_id'), 403);

        Farmer::findOrFail($id)->delete();
        return back()->with('success', 'Farmer deleted!');
    }

    public function deleteConsumer($id)
    {
        abort_unless(session('admin_id'), 403);

        Consumer::findOrFail($id)->delete();
        return back()->with('success', 'Consumer deleted!');
    }

    public function messages()
    {
        abort_unless(session('admin_id'), 403);

        $messages = ContactMessage::conversationMessages()
            ->with(['consumer', 'farmer'])
            ->latest()
            ->get();

        return view('admin_messages', compact('messages'));
    }
}
