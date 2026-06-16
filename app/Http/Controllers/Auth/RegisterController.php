<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Farmer;
use App\Models\Consumer;
use App\Models\Admin;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:farmer,consumer,admin',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ];

        if ($request->role === 'farmer') {
            if (Farmer::where('email', $request->email)->exists()) {
                return back()->withInput()->withErrors(['email' => 'This email is already registered as a farmer.']);
            }
            Farmer::create($data);
        } elseif ($request->role === 'consumer') {
            if (Consumer::where('email', $request->email)->exists()) {
                return back()->withInput()->withErrors(['email' => 'This email is already registered as a consumer.']);
            }
            Consumer::create($data);
        } elseif ($request->role === 'admin') {
            if (Admin::where('email', $request->email)->exists()) {
                return back()->withInput()->withErrors(['email' => 'This email is already registered as an admin.']);
            }
            Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('login.form')->with('success', 'Registered successfully! Please login.');
    }
}
