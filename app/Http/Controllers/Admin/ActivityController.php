<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::all(); // Ini baris 18 yang error di gambar Anda
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image',
        ]);

        $path = $request->file('image')->store('activities', 'public');

        Activity::create([
            'title' => $request->title,
            'image' => $path,
        ]);

        return redirect()->route('admin.activities.index')
                         ->with('success', 'Foto berhasil disimpan!');
    }

        public function destroy(Activity $activity)
    {
        try {
            // Hapus file gambar dari storage
            Storage::disk('public')->delete($activity->image);
            
            // Hapus data dari database
            $activity->delete();

            return redirect()->route('admin.activities.index')
                             ->with('success', '✅ Foto berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal menghapus foto.');
        }
    }
  
    public function edit(Activity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['title', 'description']);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($activity->image);
            $data['image'] = $request->file('image')->store('activities', 'public');
        }

        $activity->update($data);

        return redirect()->route('admin.activities.index')
                        ->with('success', '✅ Foto berhasil diperbarui!');
    }
}