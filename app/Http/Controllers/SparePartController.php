<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SparePart;
use Illuminate\Support\Facades\Storage;

class SparePartController extends Controller
{
    public function index()
    {
        $parts = SparePart::latest()->get();
        $lowStock = SparePart::where('stok', '<', 10)->get();
        return view('inventory.index', compact('parts', 'lowStock'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'sku'          => 'required|string|unique:spare_parts,sku',
            'nama_part'    => 'required|string|max:255',
            'kategori'     => 'required|string',
            'stok'         => 'required|integer|min:0',
            'harga_beli'   => 'required|numeric|min:0',
            'harga_jual'   => 'required|numeric|min:0',
            'deskripsi'    => 'nullable|string',
            'icon'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $data = $request->only([
            'sku', 'nama_part', 'kategori', 'stok', 
            'harga_beli', 'harga_jual', 'deskripsi'
        ]);

        // 🔥 PERBAIKAN UTAMA: Isi workshop_id
        $data['workshop_id'] = auth()->user()->workshop_id ?? 1; // sesuaikan dengan cara autentikasi workshop Anda

        // Upload Icon jika ada
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('uploads/spareparts', 'public');
        }

        SparePart::create($data);

        return redirect()->route('inventory.index')
                        ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $sparePart = SparePart::find($id);

        // Cek apakah data benar-benar ada
        if (!$sparePart) {
            return redirect()->route('inventory.index')->with('error', 'Data tidak ditemukan!');
        }

        return view('inventory.edit', compact('sparePart'));
    }

    public function update(Request $request, $id)
    {
        $sparePart = SparePart::findOrFail($id);

        $data = $request->validate([
            'sku' => 'required|string|unique:spare_parts,sku,' . $sparePart->id,
            'nama_part' => 'required|string|max:255',
            'kategori' => 'required|string',
            'stok' => 'required|integer',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            if ($sparePart->icon) Storage::disk('public')->delete($sparePart->icon);
            $data['icon'] = $request->file('icon')->store('uploads/spareparts', 'public');
        }

        $sparePart->update($data);
        return redirect()->route('inventory.index')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $sparePart = SparePart::findOrFail($id);
        if ($sparePart->icon) Storage::disk('public')->delete($sparePart->icon);
        $sparePart->delete();
        return response()->json(['success' => true]);
    }

    public function stockIn(Request $request)
    {
        $sparePart = SparePart::findOrFail($request->spare_part_id);
        $sparePart->increment('stok', $request->qty);
        return response()->json(['success' => true]);
    }
}