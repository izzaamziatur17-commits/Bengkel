<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp'  => 'nullable|string|max:20',
            'photo'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only(['name', 'email', 'no_hp']);

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $data['photo'] = $request->file('photo')->store('profile-photos', 'public');
        }

        $user->update($data);

        // Refresh session agar perubahan langsung terlihat
        Auth::setUser($user->fresh());

        return redirect()->route('profile.edit')
                        ->with('success', '✅ Profil berhasil diperbarui!');
    }
    
    public function deletePhoto()
    {
        $user = auth()->user();

        // Cek apakah user punya foto
        if ($user->photo) {
            // Hapus file foto dari folder storage/app/public
            Storage::disk('public')->delete($user->photo);

            // Hapus nama file dari database
            $user->photo = null;
            $user->save();
        }

        return back()->with('success', 'Foto profil berhasil dihapus!');
    }
}