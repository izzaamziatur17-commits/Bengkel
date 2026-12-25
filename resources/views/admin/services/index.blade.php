@extends('layouts.app')

@section('page_title', 'Kelola Layanan - BM Garage')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6 space-y-6 text-slate-800 animate-fade-in">
    
    {{-- HEADER WORKSHOP BLOCK --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-md border border-slate-800 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 text-indigo-400 font-bold uppercase tracking-wider text-xs mb-1">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                Konten Halaman Depan
            </div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight flex items-center gap-2">
                <i class="fas fa-cogs text-cyan-400"></i> Kelola Layanan Bengkel
            </h1>
            <p class="text-slate-400 text-sm mt-1 font-medium">Atur daftar layanan, deskripsi, ikon, dan label harga yang tampil di sistem utama BM Garage.</p>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('admin.services.create') }}" 
               class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white font-extrabold px-5 py-3 rounded-2xl shadow-lg text-sm tracking-wide transition duration-200 border-b-4 border-indigo-800 active:border-b-0 w-full sm:w-auto">
                <i class="fas fa-plus-circle"></i> Tambah Layanan
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-5 py-4 rounded-2xl flex items-center gap-3 font-semibold text-sm shadow-2xs animate-fade-in">
            <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    {{-- TABEL DATA LAYANAN --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse min-w-[900px]">
                <thead>
                    <tr class="text-slate-500 text-xs font-bold uppercase tracking-wider bg-slate-50 border-b border-slate-200/80">
                        <th class="px-6 py-4 text-center w-24">Ikon</th>
                        <th class="px-6 py-4 text-left w-64">Judul Layanan</th>
                        <th class="px-6 py-4 text-left">Deskripsi Detail</th>
                        <th class="px-6 py-4 text-left w-52">Label Harga</th>
                        <th class="px-6 py-4 text-center w-40">Aksi Kontrol</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-sm font-semibold">
                    @foreach($services as $service)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        
                        {{-- Kolom Ikon --}}
                        <td class="px-6 py-4 text-center">
                            <div class="w-12 h-12 bg-slate-50 border border-slate-200/80 rounded-xl flex items-center justify-center shadow-inner text-indigo-600 mx-auto group hover:border-indigo-400 transition-colors duration-150">
                                <i class="{{ $service->icon }} text-lg transition duration-200 group-hover:scale-110"></i>
                            </div>
                        </td>
                        
                        {{-- Kolom Judul Layanan --}}
                        <td class="px-6 py-4">
                            <span class="font-bold text-slate-900 block text-base tracking-tight">{{ $service->title }}</span>
                        </td>
                        
                        {{-- Kolom Deskripsi --}}
                        <td class="px-6 py-4">
                            <p class="text-xs text-slate-400 font-medium line-clamp-2 leading-relaxed max-w-xl">
                                {{ Str::limit($service->description, 120) }}
                            </p>
                        </td>
                        
                        {{-- Kolom Label Harga --}}
                        <td class="px-6 py-4">
                            <span class="inline-flex bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-lg text-xs font-bold border border-indigo-100 uppercase tracking-wide">
                                {{ $service->price_label ?: 'Tidak ada keterangan' }}
                            </span>
                        </td>
                        
                        {{-- Kolom Aksi --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center items-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('admin.services.edit', $service) }}" 
                                   class="w-8 h-8 inline-flex items-center justify-center text-cyan-600 hover:text-white hover:bg-cyan-600 bg-white border border-slate-200 rounded-lg shadow-2xs transition duration-150" 
                                   title="Ubah Layanan">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                                
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" 
                                      onsubmit="return confirm('Apakah Anda sepenuhnya yakin ingin menghapus layanan {{ addslashes($service->title) }} dari sistem?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-8 h-8 inline-flex items-center justify-center text-rose-600 hover:text-white hover:bg-rose-600 bg-white border border-slate-200 rounded-lg shadow-2xs transition duration-150" 
                                            title="Hapus Layanan">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection