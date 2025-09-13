@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="page-title">Welcome Back</h1>
        <p class="page-subtitle">Sign in to your account to continue</p>
    </div>
</div>

<div class="container">
    <div class="form-container fade-in">
        <h2 class="form-title">🔐 Login</h2>
        <p class="form-subtitle">Enter your credentials to access your account</p>
        

        <form method="POST" action="{{ route('login.perform') }}" class="row g-3">
            @csrf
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
                <label class="form-label">🔒 Password</label>
                <input type="password" name="password" 
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Enter your password">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            
            
            <div class="col-12">
                <button type="submit" class="btn btn-primary w-100">
                    🚀 Sign In
                </button>
            </div>
            
            <div class="col-12 text-center">
                <p class="text-muted">
                    Don't have an account? 
                    <a href="{{ route('register.show') }}" class="text-gradient fw-bold">
                        Create one here
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection


