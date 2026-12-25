<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'no_hp'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:admin,kasir,mekanik'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Pastikan ada '$user =' di awal baris ini
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'workshop_id' => null, 
        ]);

        // Baris di bawah ini sekarang aman karena variabel $user sudah ada
        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('login')
        ->with('success', 'Pendaftaran berhasil! Silakan login dengan akun baru Anda.');
    }
}