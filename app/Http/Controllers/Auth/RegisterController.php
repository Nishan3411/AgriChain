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
    public function showForm() {
        return view('register');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ];

        if ($request->role === 'farmer') {
            Farmer::create($data);
        } elseif ($request->role === 'consumer') {
            Consumer::create($data);
        } elseif ($request->role === 'admin') {
            Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('login.form')->with('success','Registered successfully! Please login.');
    }
}
