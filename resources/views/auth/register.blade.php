@extends('layouts.app', ['title' => 'Register'])

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-logo">&#10133;</div>
        <h2>Create Account</h2>
        <p>Start renting your perfect gown</p>

        <form action="{{ route('register') }}" method="POST" class="form-grid">
            @csrf
            <label>Full Name</label>
            <input type="text" name="full_name" placeholder="Enter your full name" value="{{ old('full_name') }}" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>

            <label>Contact Number</label>
            <input type="text" name="contact_number" placeholder="Enter your contact number" value="{{ old('contact_number') }}">

            <label>Password</label>
            <input type="password" name="password" placeholder="Create password" required>

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Confirm password" required>

            <button type="submit" class="btn-primary">Create Account</button>
        </form>

        <p class="auth-foot">Already registered? <a href="{{ route('login.form') }}">Sign in</a></p>
    </div>
</div>
@endsection
