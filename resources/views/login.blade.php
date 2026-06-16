@extends('layouts.app')

@section('content')
    <h2>Login</h2>

    @if(session('success'))
        <p class="alert-success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul class="alert-error">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Login as:</label>
            <select name="role" required>
                <option value="farmer">Farmer</option>
                <option value="consumer">Consumer</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button type="submit">Login</button>
    </form>

    <p>Don’t have an account? <a href="{{ route('register.form') }}">Register</a></p>
<!-- Footer -->
    @endsection
