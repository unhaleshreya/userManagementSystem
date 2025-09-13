@extends('layouts.app')

@section('content')
<div class="welcome-container">
    <div class="welcome-card">
        <h1 class="welcome-title">Welcome to Our Platform</h1>
        <p class="welcome-subtitle">Your gateway to amazing experiences and seamless user management</p>
        
        @auth
            <div class="welcome-message">
                <strong>Hello, {{ auth()->user()->name }}!</strong><br>
                You're successfully logged in and ready to explore.
            </div>
            
            @if(auth()->user()->role === 'Admin')
                <a class="btn-welcome btn-admin-welcome" href="{{ route('admin.dashboard') }}">
                    🚀 Go to Admin Dashboard
                </a>
            @endif
            
            
        @else
            <div class="welcome-message">
                Join thousands of users who trust our platform for their needs.<br>
                Get started today with a simple registration process.
            </div>
            
            <a class="btn-welcome btn-primary-welcome" href="{{ route('register.show') }}">
                Get Started
            </a>
            <a class="btn-welcome btn-outline-welcome" href="{{ route('login.show') }}">
                Sign In
            </a>
            
            
        @endauth
    </div>
</div>
@endsection


