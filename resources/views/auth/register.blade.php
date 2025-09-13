@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="page-title">Join Our Community</h1>
        <p class="page-subtitle">Create your account and start your journey with us</p>
    </div>
</div>

<div class="container">
    <div class="form-container fade-in">
        <h2 class="form-title">✨ Create Account</h2>
        <p class="form-subtitle">Fill in your details to get started</p>
        
    

        <form method="POST" action="{{ route('register.perform') }}" class="row g-3">
            @csrf
            <div class="col-md-6">
                <label class="form-label">👤 Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="Enter your full name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label class="form-label">🏷️ Username</label>
                <input type="text" name="username" value="{{ old('username') }}" 
                       class="form-control @error('username') is-invalid @enderror"
                       placeholder="Choose a unique username">
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label class="form-label">📧 Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Enter your email address">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label class="form-label">📍 Location</label>
                <input type="text" name="location" value="{{ old('location') }}" 
                       class="form-control @error('location') is-invalid @enderror"
                       placeholder="Enter your location">
                @error('location')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label class="form-label">🔒 Password</label>
                <input type="password" name="password" 
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Create a strong password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="col-md-6">
                <label class="form-label">🔐 Confirm Password</label>
                <input type="password" name="password_confirmation" 
                       class="form-control"
                       placeholder="Confirm your password">
            </div>
            
            
            
            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">
                    🚀 Create Account
                </button>
            </div>
            
            <div class="col-12 text-center">
                <p class="text-muted">
                    Already have an account? 
                    <a href="{{ route('login.show') }}" class="text-gradient fw-bold">
                        Sign in here
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection


