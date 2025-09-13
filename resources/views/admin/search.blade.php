@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="page-title">User Management</h1>
        <p class="page-subtitle">Search and manage user accounts</p>
    </div>
</div>

<div class="container">
    <div class="search-form fade-in">
        <h3 class="dashboard-title">🔍 Search Users</h3>
        <form method="GET" action="{{ route('admin.search.perform') }}" class="row g-3">
            <div class="col-md-8">
                <input type="text" name="q" value="{{ old('q', $q) }}" 
                       placeholder="Search by username, email, or name..." 
                       class="search-input @error('q') is-invalid @enderror">
                @error('q')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    🔍 Search Users
                </button>
            </div>
        </form>
    </div>

    @if($users->count())
        <div class="table-container fade-in">
            <div class="p-3 border-bottom">
                <h4 class="mb-0">
                    📊 Search Results 
                    <span class="badge bg-info">{{ $users->count() }} users found</span>
                </h4>
            </div>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>👤 Name</th>
                            <th>🏷️ Username</th>
                            <th>📧 Email</th>
                            <th>📍 Location</th>
                            <th>🛡️ Role</th>
                            <th>📅 Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $user->id }}</span>
                                </td>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                </td>
                                <td>
                                    <code>{{ $user->username }}</code>
                                </td>
                                <td>
                                    <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                        {{ $user->email }}
                                    </a>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $user->location ?? 'Not specified' }}</span>
                                </td>
                                <td>
                                    @if($user->role === 'Admin')
                                        <span class="badge bg-danger">{{ $user->role }}</span>
                                    @else
                                        <span class="badge bg-info">{{ $user->role }}</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="dashboard-card text-center">
            <div class="mb-4">
                <div style="font-size: 4rem;">🔍</div>
            </div>
            <h3 class="text-muted">No Users Found</h3>
            <p class="text-muted">
                @if(request('q'))
                    No users match your search criteria "{{ request('q') }}".
                @else
                    Start by searching for users using the form above.
                @endif
            </p>
            @if(request('q'))
                <a href="{{ route('admin.search.show') }}" class="btn btn-outline-primary">
                    🔄 Clear Search
                </a>
            @endif
        </div>
    @endif

    <div class="text-center mt-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            ← Back to Dashboard
        </a>
    </div>
</div>
@endsection


