<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Menampilkan Form Kelola Tentang Kami langsung di /admin/about
     */
    public function index()
    {
        // Cari data pertama, jika tidak ada, buat objek baru kosong agar tidak NULL di view
        $about = About::first();
        
        if (!$about) {
            $about = new About();
            // Berikan nilai default sementara di memori agar form tidak kosong melompong
            $about->subtitle = 'FILOSOFI KERJA';
            $about->title = 'Tentang BM Garage';
            $about->description = 'BM Garage adalah bengkel motor premium...';
            $about->stat_count_1 = '100%';
            $about->stat_label_1 = 'SUKU CADANG ASLI';
            $about->stat_count_2 = '500+';
            $about->stat_label_2 = 'MOTOR TERLAYANI';
            $about->stat_count_3 = '10+';
            $about->stat_label_3 = 'MEKANIK AHLI';
            $about->stat_count_4 = '4.9';
            $about->stat_label_4 = 'RATING PELANGGAN';
        }

        return view('admin.about.edit', compact('about'));
    }

    /**
     * Fallback untuk mencegah error jikalau user mengakses /admin/about/edit
     */
    public function edit()
    {
        return redirect()->route('admin.about.index');
    }

    /**
     * Mengolah Update Data (Proses C-R-U-D)
     */
    public function update(Request $request)
    {
        // Ambil data pertama, jika tidak ada maka buat instansiasi baru
        $about = About::first();
        if (!$about) {
            $about = new About();
        }

        $validated = $request->validate([
            'subtitle'     => 'nullable|string|max:255',
            'title'        => 'required|string|max:255',
            'description'  => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            
            // Validasi Lapangan Statistik 1 & 2
            'stat_count_1' => 'nullable|string|max:50',
            'stat_label_1' => 'nullable|string|max:100',
            'stat_count_2' => 'nullable|string|max:50',
            'stat_label_2' => 'nullable|string|max:100',
            
            // Validasi Lapangan Statistik 3 & 4
            'stat_count_3' => 'nullable|string|max:50',
            'stat_label_3' => 'nullable|string|max:100',
            'stat_count_4' => 'nullable|string|max:50',
            'stat_label_4' => 'nullable|string|max:100',
        ]);

        // Pengelolaan Upload Foto Banner
        if ($request->hasFile('image')) {
            if ($about->image && Storage::disk('public')->exists($about->image)) {
                Storage::disk('public')->delete($about->image);
            }
            $validated['image'] = $request->file('image')->store('about', 'public');
        }

        // Menggunakan fill() untuk mendukung penyimpanan baru maupun update
        $about->fill($validated);
        $about->save();

        return redirect()->route('admin.about.index')->with('success', 'Konten profil Tentang Kami berhasil diperbarui!');
    }
}