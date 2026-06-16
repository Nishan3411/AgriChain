<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Consumer;
use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomLoginController extends Controller
{
    public function showForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:farmer,consumer,admin',
        ]);

        if ($request->role === 'farmer') {
            $user = Farmer::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                $request->session()->invalidate();
                $request->session()->regenerate();
                session(['farmer_id' => $user->id]);
                return redirect()->route('farmer.dashboard');
            }
        }

        if ($request->role === 'consumer') {
            $user = Consumer::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                $request->session()->invalidate();
                $request->session()->regenerate();
                session(['consumer_id' => $user->id]);
                return redirect()->route('consumer.dashboard');
            }
        }

        if ($request->role === 'admin') {
            $user = Admin::where('email', $request->email)->first();
            if ($user && Hash::check($request->password, $user->password)) {
                $request->session()->invalidate();
                $request->session()->regenerate();
                session(['admin_id' => $user->id]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withInput($request->only('email', 'role'))
            ->withErrors(['email' => 'Invalid credentials or role']);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
