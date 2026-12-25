@extends('layouts.app')

@section('page_title', 'Tambah Layanan - BM Garage')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-6 text-slate-800 animate-fade-in">
    
    {{-- HEADER BANNER MATCHES THE CORE THEME --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-md border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
            {{-- ICON COMPONENT --}}
            <div class="text-cyan-400 text-3xl pt-1">
                <i class="fas fa-tools"></i>
            </div>
            <div>
                {{-- BADGE LABEL --}}
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    Konten Halaman Depan
                </div>
                {{-- MAIN TITLE --}}
                <h1 class="text-2xl font-black text-white tracking-tight">
                    Tambah Layanan Baru
                </h1>
                {{-- SUBTITLE --}}
                <p class="text-slate-400 text-xs md:text-sm mt-1 font-medium">
                    Daftarkan jenis layanan baru yang akan ditampilkan pada profile bengkel BM Garage
                </p>
            </div>
        </div>
        {{-- BUTTON CORNER POSITIONED INSIDE THE BANNER --}}
        <div class="shrink-0 sm:self-center">
            <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/10 text-white font-bold px-4 py-2.5 rounded-xl transition text-xs shadow-2xs backdrop-blur-xs">
                <i class="fas fa-arrow-left text-slate-300"></i> Kembali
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
    <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-sm border-b border-slate-50 pb-3">
                <i class="fas fa-cog text-indigo-500"></i> Detail Informasi Layanan Bengkel
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                
                {{-- JUDUL LAYANAN --}}
                <div class="md:col-span-7">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">
                        Judul Layanan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-file-signature"></i></span>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" 
                               placeholder="Contoh: Servis Rutin Berkala" required>
                    </div>
                </div>

                {{-- PILIH ICON --}}
                <div class="md:col-span-5">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">
                        Pilih Icon Layanan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-icons"></i></span>
                        <select name="icon" 
                                class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl pl-11 pr-10 py-3.5 text-sm bg-slate-50/30 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition appearance-none" required>
                            <option value="">-- Pilih Icon Bengkel --</option>
                            <option value="fas fa-oil-can" {{ old('icon') == 'fas fa-oil-can' ? 'selected' : '' }}>🛢️ Oli & Pelumas (fas fa-oil-can)</option>
                            <option value="fas fa-tools" {{ old('icon') == 'fas fa-tools' ? 'selected' : '' }}>🔧 Servis Umum (fas fa-tools)</option>
                            <option value="fas fa-wrench" {{ old('icon') == 'fas fa-wrench' ? 'selected' : '' }}>🔩 Turun Mesin (fas fa-wrench)</option>
                            <option value="fas fa-cog" {{ old('icon') == 'fas fa-cog' ? 'selected' : '' }}>⚙️ Rekondisi (fas fa-cog)</option>
                            <option value="fas fa-car" {{ old('icon') == 'fas fa-car' ? 'selected' : '' }}>🚗 Servis Rutin (fas fa-car)</option>
                            <option value="fas fa-bolt" {{ old('icon') == 'fas fa-bolt' ? 'selected' : '' }}>⚡ Kelistrikan (fas fa-bolt)</option>
                            <option value="fas fa-shield-alt" {{ old('icon') == 'fas fa-shield-alt' ? 'selected' : '' }}>🛡️ Garansi (fas fa-shield-alt)</option>
                            <option value="fas fa-tachometer-alt" {{ old('icon') == 'fas fa-tachometer-alt' ? 'selected' : '' }}>📊 Tune Up (fas fa-tachometer-alt)</option>
                            <option value="fas fa-cogs" {{ old('icon') == 'fas fa-cogs' ? 'selected' : '' }}>⚙️ CVT & Transmisi (fas fa-cogs)</option>
                            <option value="fas fa-brake" {{ old('icon') == 'fas fa-brake' ? 'selected' : '' }}>🛑 Rem Sistem (fas fa-brake)</option>
                            <option value="fas fa-battery-full" {{ old('icon') == 'fas fa-battery-full' ? 'selected' : '' }}>🔋 Aki & Daya (fas fa-battery-full)</option>
                            <option value="fas fa-star" {{ old('icon') == 'fas fa-star' ? 'selected' : '' }}>⭐ Premium Service (fas fa-star)</option>
                        </select>
                        <div class="pointer-events-none absolute right-4 flex items-center text-slate-400">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                {{-- LABEL HARGA & KETERANGAN --}}
                <div class="md:col-span-12">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Label Harga & Keterangan Tambahan</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-tags"></i></span>
                        <input type="text" name="price_label" value="{{ old('price_label') }}"
                               class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl pl-11 pr-4 py-3.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition bg-slate-50/30" 
                               placeholder="Contoh: Mulai Rp 75.000 • Termasuk cek gratis">
                    </div>
                </div>

                {{-- DESKRIPSI --}}
                <div class="md:col-span-12">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">
                        Deskripsi Detail Layanan <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="description" rows="4" 
                              class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl px-4 py-3.5 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition bg-slate-50/30" 
                              placeholder="Jelaskan detail pengerjaan layanan ini secara lengkap..." required>{{ old('description') }}</textarea>
                </div>

            </div>
        </div>

        {{-- FOOTER BUTTON CONTROLS --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.services.index') }}" 
               class="px-6 py-3 border border-slate-200 bg-white rounded-xl font-bold text-slate-400 hover:text-slate-600 transition text-xs shadow-2xs">
                Batal
            </a>
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition text-xs shadow-md shadow-indigo-600/10 flex items-center gap-1.5 tracking-wide">
                <i class="fas fa-save text-[10px] text-cyan-300"></i> Simpan Layanan
            </button>
        </div>
    </form>
</div>
@endsection