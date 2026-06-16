<?php

namespace App\Http\Controllers\Auth;

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Farmer;
use App\Models\Consumer;
use App\Models\Admin;

class CustomLoginController extends Controller
{
    public function showForm() {
        return view('login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required'
        ]);

        if ($request->role === 'farmer') {
            $user = Farmer::where('email',$request->email)->first();
            if ($user && Hash::check($request->password,$user->password)) {
                session(['farmer_id'=>$user->id]);
                return redirect()->route('farmer.dashboard');
            }
        }

        if ($request->role === 'consumer') {
            $user = Consumer::where('email',$request->email)->first();
            if ($user && Hash::check($request->password,$user->password)) {
                session(['consumer_id'=>$user->id]);
                return redirect()->route('consumer.dashboard');
            }
        }

        if ($request->role === 'admin') {
            $user = Admin::where('email',$request->email)->first();
            if ($user && Hash::check($request->password,$user->password)) {
                session(['admin_id'=>$user->id]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['email'=>'Invalid credentials or role']);
    }

    public function logout() {
        session()->flush();
        return redirect('/');
    }
}
