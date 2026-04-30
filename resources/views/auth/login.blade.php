@extends('layouts.app', ['title' => 'Login'])

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">&#10132;</div>
        <h2>Welcome Back</h2>
        <p class="auth-sub">Gown Rental Management System</p>

        <form action="{{ route('login') }}" method="POST" class="form-grid">
            @csrf
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit" class="btn-primary">Sign In</button>
        </form>

        <p class="auth-foot">Don't have an account? <a href="{{ route('register.form') }}">Register here</a></p>
        <p class="auth-note">Secure staff and customer access portal</p>
    </div>
</div>
@endsection
