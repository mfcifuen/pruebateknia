<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller {
    public function index() { return User::paginate(10); }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required', 'email' => 'required|email|unique:users',
            'password' => 'required|confirmed', 'balance' => 'required|numeric|min:0'
        ]);
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }

    public function show(User $user) { return $user; }

    public function update(Request $request, User $user) {
        $user->update($request->only('name', 'email')); // Balance no editable aquí
        return $user;
    }

    public function destroy(User $user) {
        if ($user->sentTransactions()->exists()) return response()->json(['error' => 'Usuario con historial'], 409);
        $user->delete();
        return response()->noContent();
    }
}