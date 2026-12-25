<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Activity; 

class ActivityController extends Controller
{
    // 1. Menampilkan tabel galeri di halaman admin
    public function index()
    {
        $activities = Activity::all();
        return view('admin.activities.index', compact('activities'));
    }

    // 2. Menampilkan form tambah foto
    public function create()
    {
        return view('admin.activities.create');
    }

        public function store(Request $request)
        {
            // Matikan validasi sementara untuk test
            // $request->validate([
            //     'title' => 'required|string|max:255',
            //     'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            // ]);

            $data = [
                'title' => $request->title,
                'description' => $request->description ?? null,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('activities', 'public');
            }

            Activity::create($data);

            return redirect()->route('admin.activities.index')
                            ->with('success', '✅ Foto berhasil disimpan!');
        }

        public function update(Request $request, $id)
        {
            $activity = Activity::findOrFail($id);

            $data = [
                'title' => $request->title,
                'description' => $request->description ?? null,
            ];

            if ($request->hasFile('image')) {
                // Hapus gambar lama
                if ($activity->image) {
                    Storage::disk('public')->delete($activity->image);
                } elseif ($activity->foto) {  // fallback kalau kolomnya foto
                    Storage::disk('public')->delete($activity->foto);
                }

                $data['image'] = $request->file('image')->store('activities', 'public');
            }

            $activity->update($data);

            return redirect()->route('admin.activities.index')
                            ->with('success', '✅ Foto berhasil diperbarui!');
        }

        public function destroy($id)
        {
            $activity = Activity::findOrFail($id);

            // Hapus file gambar (support kedua kemungkinan nama kolom)
            if ($activity->image && Storage::disk('public')->exists($activity->image)) {
                Storage::disk('public')->delete($activity->image);
            } elseif ($activity->foto && Storage::disk('public')->exists($activity->foto)) {
                Storage::disk('public')->delete($activity->foto);
            }

            $activity->delete();

            return redirect()->route('admin.activities.index')
                            ->with('success', 'Aktivitas berhasil dihapus!');
        }

        // 4. Menampilkan form edit
        public function edit($id)
        {
            $activity = Activity::findOrFail($id);
            return view('admin.activities.edit', compact('activity'));
        }
}