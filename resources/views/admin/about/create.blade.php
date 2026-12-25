@extends('layouts.app')

@section('page_title', 'Tambah Tentang Kami - BM Garage')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-6 text-slate-800 animate-fade-in">
    
    {{-- HEADER WORKSHOP BLOCK --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-md border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="text-cyan-400 text-3xl pt-1">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div>
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    Profil Perusahaan
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Tambah Data Tentang Kami</h1>
                <p class="text-slate-400 text-xs mt-1 font-medium">Buat arsip informasi dasar profil instansi/bengkel baru pada sistem BM Garage.</p>
            </div>
        </div>
        <div class="shrink-0 sm:self-center">
            <a href="{{ route('admin.about.index') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/10 text-white font-bold px-4 py-2.5 rounded-xl transition text-xs shadow-2xs backdrop-blur-xs uppercase tracking-wide">
                <i class="fas fa-arrow-left text-slate-300"></i> Kembali ke Dashboard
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

    {{-- DATA ARREST CREATION FORM --}}
    <form action="{{ route('admin.about.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-sm border-b border-slate-50 pb-3">
                <i class="fas fa-folder-plus text-indigo-500"></i> Entri Master Data Profil Baru
            </div>

            {{-- JUDUL UTAMA --}}
            <div>
                <label for="title" class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">
                    Judul Utama <span class="text-rose-500">*</span>
                </label>
                <div class="relative flex items-center">
                    <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-heading"></i></span>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                           class="w-full border border-slate-200 text-slate-800 font-extrabold rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" 
                           placeholder="Masukkan nama/judul profil..." required>
                </div>
            </div>

            {{-- DESKRIPSI UTAMA --}}
            <div>
                <label for="description" class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">
                    Deskripsi Utama <span class="text-rose-500">*</span>
                </label>
                <textarea name="description" id="description" rows="4" 
                          class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30 resize-none" 
                          placeholder="Tulis narasi deskripsi operasional profil secara mendalam..." required>{{ old('description') }}</textarea>
            </div>

            {{-- GRID AREA VISI & MISI --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- VISI CARD --}}
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <label for="vision" class="block text-[11px] uppercase tracking-wider text-indigo-700 font-black flex items-center gap-1.5">
                        <i class="fas fa-eye text-[10px]"></i> Pernyataan Visi
                    </label>
                    <textarea name="vision" id="vision" rows="4" 
                              class="w-full border border-slate-200 rounded-xl p-3.5 text-xs font-semibold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 focus:outline-none bg-white resize-none" 
                              placeholder="Masukkan capaian atau tujuan jangka panjang...">{{ old('vision') }}</textarea>
                </div>
                
                {{-- MISI CARD --}}
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-2">
                    <label for="mission" class="block text-[11px] uppercase tracking-wider text-indigo-700 font-black flex items-center gap-1.5">
                        <i class="fas fa-bullseye text-[10px]"></i> Pernyataan Misi
                    </label>
                    <textarea name="mission" id="mission" rows="4" 
                              class="w-full border border-slate-200 rounded-xl p-3.5 text-xs font-semibold focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 focus:outline-none bg-white resize-none" 
                              placeholder="Masukkan poin eksekusi misi operasional...">{{ old('mission') }}</textarea>
                </div>
            </div>

            {{-- GAMBAR INPUT FILE AREA --}}
            <div>
                <label for="image" class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">
                    Unggah Gambar Penunjang <span class="text-slate-400 font-bold lowercase">(opsional)</span>
                </label>
                <div class="p-4 border border-dashed border-slate-200 rounded-2xl bg-slate-50/30 space-y-1.5">
                    <input type="file" name="image" id="image" accept="image/*" 
                           class="w-full text-slate-500 font-semibold text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition shadow-2xs cursor-pointer">
                    <p class="text-[11px] text-slate-400 font-semibold">Format didukung berkas gambar: JPG, JPEG, atau PNG. Maksimal ukuran file 2MB.</p>
                </div>
            </div>
        </div>

        {{-- FOOTER ACTIONS --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.about.index') }}" 
               class="px-6 py-3 border border-slate-200 bg-white rounded-xl font-bold text-slate-400 hover:text-slate-600 transition text-xs shadow-2xs">
                Batal
            </a>
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition text-xs shadow-md shadow-indigo-600/10 flex items-center gap-1.5 tracking-wide uppercase">
                <i class="fas fa-save text-[10px] text-cyan-300"></i> Simpan Data Baru
            </button>
        </div>
    </form>
</div>
@endsection