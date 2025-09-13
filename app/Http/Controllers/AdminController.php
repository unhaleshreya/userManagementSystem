<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function showSearch()
    {
        $users = User::query()
            ->orderByDesc('created_at')
            ->limit(50)
            ->get(['id', 'name', 'username', 'email', 'location', 'role', 'created_at']);

        return view('admin.search', ['users' => $users, 'q' => '']);
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $query = User::query();
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%");
            });
        }

        $users = $query
            ->orderByDesc('created_at')
            ->limit(50)
            ->get(['id', 'name', 'username', 'email', 'location', 'role', 'created_at']);

        return view('admin.search', ['users' => $users, 'q' => $q]);
    }
}


