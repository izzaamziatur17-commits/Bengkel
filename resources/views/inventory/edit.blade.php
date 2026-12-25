@extends('layouts.app')

@section('page_title', 'Edit Suku Cadang - BM Garage')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-6 text-slate-700 animate-fade-in">
    
    {{-- HEADER BANNER MATCHES THE INDEX --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-sm border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
            {{-- ICON COMPONENT (CYAN) --}}
            <div class="text-cyan-400 text-3xl pt-1">
                <i class="fas fa-edit"></i>
            </div>
            <div>
                {{-- BADGE LABEL --}}
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    Sistem Inventori Bengkel
                </div>
                {{-- MAIN TITLE --}}
                <h1 class="text-2xl font-black text-white tracking-tight">
                    Edit Suku Cadang
                </h1>
                {{-- SUBTITLE WITH SKU --}}
                <p class="text-slate-400 text-xs md:text-sm mt-1 font-medium">
                    Mengubah data produk SKU: <strong class="text-cyan-400 font-mono font-bold bg-white/10 px-2 py-0.5 rounded-md ml-1">{{ $sparePart->sku }}</strong>
                </p>
            </div>
        </div>
        {{-- BUTTON CORNER POSITIONED INSIDE THE BANNER --}}
        <div class="shrink-0 sm:self-center">
            <a href="{{ route('inventory.index') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/10 text-white font-bold px-4 py-2.5 rounded-xl transition text-xs shadow-2xs backdrop-blur-xs">
                <i class="fas fa-arrow-left text-slate-300"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    {{-- ERROR VALIDATION ALERT --}}
    @if ($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl shadow-xs text-sm">
            <div class="font-bold mb-1.5 flex items-center gap-2 text-rose-800">
                <i class="fas fa-exclamation-circle text-rose-500"></i> Gagal menyimpan data karena:
            </div>
            <ul class="list-disc list-inside space-y-0.5 font-semibold pl-1 text-rose-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- MAIN FORM SUBMISSION --}}
    <form method="POST" action="{{ route('inventory.update', $sparePart->id) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- SECTION 1: DATA UTAMA BARANG --}}
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-xs space-y-6">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-sm border-b border-slate-50 pb-3">
                <i class="fas fa-box text-indigo-500"></i> Detail Suku Cadang
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                {{-- NAMA PART --}}
                <div class="md:col-span-7">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Nama Barang / Suku Cadang</label>
                    <input type="text" name="nama_part" value="{{ old('nama_part', $sparePart->nama_part) }}"
                           class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" required>
                </div>

                {{-- SKU CODE --}}
                <div class="md:col-span-5">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Kode SKU / Part Number</label>
                    <input type="text" name="sku" value="{{ old('sku', $sparePart->sku) }}"
                           class="w-full border border-slate-200 text-slate-800 font-mono font-semibold rounded-2xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" required>
                </div>

                {{-- CATEGORY SELECTION --}}
                <div class="md:col-span-6">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Kategori</label>
                    <div class="relative flex items-center">
                        <select name="kategori" 
                                class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl px-4 py-3.5 bg-slate-50/30 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition appearance-none pr-10 text-sm" required>
                            <option value="Mesin" {{ old('kategori', $sparePart->kategori) == 'Mesin' ? 'selected' : '' }}>Mesin</option>
                            <option value="Rem" {{ old('kategori', $sparePart->kategori) == 'Rem' ? 'selected' : '' }}>Rem</option>
                            <option value="Ban" {{ old('kategori', $sparePart->kategori) == 'Ban' ? 'selected' : '' }}>Ban</option>
                            <option value="Oli" {{ old('kategori', $sparePart->kategori) == 'Oli' ? 'selected' : '' }}>Oli & Pelumas</option>
                            <option value="Elektrikal" {{ old('kategori', $sparePart->kategori) == 'Elektrikal' ? 'selected' : '' }}>Elektrikal</option>
                            <option value="Lainnya" {{ old('kategori', $sparePart->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <div class="pointer-events-none absolute right-4 flex items-center text-slate-400">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- STOK BARANG --}}
                <div class="md:col-span-6">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Stok Barang</label>
                    <input type="number" name="stok" value="{{ old('stok', $sparePart->stok) }}" min="0" 
                           class="w-full border border-slate-200 text-slate-800 font-bold rounded-2xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" required>
                </div>

                {{-- INPUT FILE ICON + PREVIEW --}}
                <div class="md:col-span-12">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Ganti Gambar / Foto Suku Cadang</label>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 border border-slate-100 rounded-2xl bg-slate-50/30">
                        {{-- Preview Container --}}
                        <div class="w-16 h-16 bg-white border border-slate-200 rounded-xl flex items-center justify-center overflow-hidden shrink-0 p-1.5 shadow-2xs">
                            @if($sparePart->icon && file_exists(public_path('storage/' . $sparePart->icon)))
                                <img src="{{ asset('storage/' . $sparePart->icon) }}" alt="Preview" class="max-h-full max-w-full object-contain rounded-lg">
                            @else
                                <i class="fas fa-cubes text-slate-300 text-xl"></i>
                            @endif
                        </div>
                        <div class="w-full">
                            <input type="file" name="icon" accept="image/*"
                                   class="w-full text-slate-500 font-semibold text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 shadow-2xs">
                            <p class="text-[11px] text-slate-400 font-medium mt-1">Biarkan kosong jika tidak ingin mengubah gambar. Maksimal 2MB.</p>
                        </div>
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="md:col-span-12">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Deskripsi Produk (Opsional)</label>
                    <textarea name="deskripsi" rows="3" 
                              class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" 
                              placeholder="Tuliskan keterangan tambahan atau kecocokan tipe motor suku cadang ini...">{{ old('deskripsi', $sparePart->deskripsi) }}</textarea>
                </div>
            </div>
        </div>

        {{-- SECTION 2: HARGA MANAJEMEN --}}
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-xs space-y-6">
            <div class="flex items-center gap-2 text-slate-800 font-bold text-sm border-b border-slate-50 pb-3">
                <i class="fas fa-tags text-indigo-500"></i> Manajemen Harga
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- HARGA BELI --}}
                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Harga Beli Dasar (Modal)</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-sm font-bold text-slate-400 select-none">Rp</span>
                        <input type="number" name="harga_beli" value="{{ old('harga_beli', $sparePart->harga_beli) }}"
                               class="w-full border border-slate-200 rounded-2xl pl-10 pr-4 py-3.5 font-semibold text-slate-800 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" required>
                    </div>
                </div>

                {{-- HARGA JUAL --}}
                <div>
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Harga Jual Toko (Konsumen)</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-sm font-bold text-slate-400 select-none">Rp</span>
                        <input type="number" name="harga_jual" value="{{ old('harga_jual', $sparePart->harga_jual) }}"
                               class="w-full border border-slate-200 rounded-2xl pl-10 pr-4 py-3.5 font-bold text-slate-900 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" required>
                    </div>
                </div>
            </div>
        </div>

        {{-- FOOTER BUTTON CONTROLS --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('inventory.index') }}" 
               class="px-6 py-3 border border-slate-200 bg-white rounded-xl font-bold text-slate-500 hover:bg-slate-50 hover:text-slate-700 transition text-xs shadow-2xs">
                Batal
            </a>
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition text-xs shadow-md shadow-indigo-600/10 flex items-center gap-1.5 tracking-wide">
                <i class="fas fa-save text-[10px]"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection