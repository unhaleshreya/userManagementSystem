@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="page-title">Admin Dashboard</h1>
        <p class="page-subtitle">Manage your application and users</p>
    </div>
</div>

<div class="container">

    <div class="row">
        <div class="col-md-16">
            <div class="dashboard-card">
                <h3 class="dashboard-title">🚀 Quick Actions</h3>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ route('admin.search.show') }}" class="btn btn-primary w-100">
                            🔍 User Search
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="/" class="btn btn-outline-primary w-100">
                            🏠 Home Page
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection


