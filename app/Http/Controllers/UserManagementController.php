<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index()
    {
        $this->ensureAdmin();

        return view('pos.users', [
            'users' => User::query()->latest()->get(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $this->ensureAdmin();

        User::query()->create([
            'name' => $request->string('name')->value(),
            'email' => $request->string('email')->value(),
            'role' => $request->string('role')->value(),
            'password' => Hash::make($request->string('password')->value()),
            'email_verified_at' => now(),
        ]);

        return back()->with('status', 'User baru berhasil dibuat.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'admin', 403);
    }
}
