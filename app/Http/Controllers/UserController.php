<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; // Tambahkan ini untuk fungsi logout

class UserController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $users = User::where('workshop_id', auth()->user()->workshop_id)->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,mechanic,cashier'
        ]);

        User::create([
            'workshop_id' => auth()->user()->workshop_id,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // (Opsional) Keluarkan/logout admin saat ini jika memang ingin menampilkan form login kembali
        // Hapus atau beri komentar pada 3 baris di bawah ini jika admin tidak boleh logout otomatis
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke halaman login
        return redirect()->route('login')
                         ->with('success', '✅ Staff berhasil ditambahkan! Silakan login.');
    }

    public function destroy(User $user)
    {
        if ($user->workshop_id !== auth()->user()->workshop_id) {
            abort(403);
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri!');
        }

        $user->delete();

        return back()->with('success', '✅ Staff berhasil dihapus!');
    }
}