@extends('layouts.app')

@section('page_title', 'Kelola Galeri Aktivitas - BM Garage')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6 space-y-6 text-slate-800 animate-fade-in">
    
    {{-- TOP HEADER SECTION --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-md border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="text-cyan-400 text-3xl pt-1">
                <i class="fas fa-camera-retro"></i>
            </div>
            <div>
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    Konten Halaman Depan
                </div>
                <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                    Kelola Galeri Aktivitas
                </h1>
                <p class="text-slate-400 text-xs md:text-sm mt-1 font-medium">
                    Kelola foto dokumentasi kegiatan operasional bengkel yang tampil di landing page utama BM Garage
                </p>
            </div>
        </div>
        <div class="shrink-0 sm:self-center">
            <a href="{{ route('admin.activities.create') }}" 
               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-3 rounded-xl transition text-xs shadow-md shadow-indigo-600/10 tracking-wide uppercase">
                <i class="fas fa-plus text-[10px]"></i> Tambah Aktivitas
            </a>
        </div>
    </div>

    {{-- NOTIFICATION ALERT --}}
    @if(session('success'))
    <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl text-sm font-semibold flex items-center gap-2.5 shadow-2xs">
        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
        <i class="fas fa-check-circle text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif

    <div class="space-y-3">
        
        {{-- TABLE HEADER FOR DESKTOP --}}
        <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-3.5 bg-slate-100/80 rounded-2xl text-[11px] uppercase tracking-wider text-slate-500 font-black border border-slate-200/50">
            <div class="col-span-2 flex items-center gap-2"><i class="fas fa-image text-slate-400"></i> Media Foto</div>
            <div class="col-span-3 flex items-center gap-2"><i class="fas fa-heading text-slate-400"></i> Judul Dokumentasi</div>
            <div class="col-span-5 flex items-center gap-2"><i class="fas fa-align-left text-slate-400"></i> Deskripsi Kegiatan</div>
            <div class="col-span-2 text-center flex items-center justify-center gap-2"><i class="fas fa-cog text-slate-400"></i> Tindakan</div>
        </div>

        {{-- DYNAMIC ACTIVITIES LIST --}}
        <div class="space-y-3">
            @forelse($activities ?? [] as $activity)
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs hover:shadow-md hover:border-indigo-200 transition-all duration-300 relative overflow-hidden group">
                
                {{-- VISUAL SIDE INDICATOR BAR --}}
                <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-slate-200 group-hover:bg-indigo-600 transition-colors duration-300"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center p-5 pl-7">
                    
                    {{-- PHOTO CONTAINER --}}
                    <div class="col-span-2">
                        @if($activity->image)
                            <div class="w-full md:w-28 aspect-video bg-slate-50 rounded-2xl overflow-hidden shadow-2xs border border-slate-100 p-0.5 group-hover:scale-[1.02] transition-transform duration-300">
                                <img src="{{ asset('storage/' . $activity->image) }}" 
                                     class="w-full h-full object-cover rounded-xl" alt="Activity Image">
                            </div>
                        @else
                            <div class="w-full md:w-28 aspect-video bg-slate-50 border border-dashed border-slate-200 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-image text-slate-300 text-xl"></i>
                            </div>
                        @endif
                    </div>
                    
                    {{-- TITLE SECTION --}}
                    <div class="col-span-3 md:border-l md:border-slate-100 md:pl-5">
                        <span class="block md:hidden text-[11px] uppercase font-black text-slate-400 mb-1">Judul</span>
                        <h3 class="font-extrabold text-slate-900 text-sm md:text-base tracking-tight leading-snug group-hover:text-indigo-950 transition-colors">
                            {{ $activity->title }}
                        </h3>
                    </div>
                    
                    {{-- DESCRIPTION SECTION --}}
                    <div class="col-span-5 md:border-l md:border-slate-100 md:pl-5">
                        <span class="block md:hidden text-[11px] uppercase font-black text-slate-400 mb-1">Deskripsi</span>
                        <p class="text-slate-500 text-xs md:text-sm font-semibold leading-relaxed line-clamp-2 md:pr-4">
                            {{ Str::limit($activity->description, 140) }}
                        </p>
                    </div>
                    
                    {{-- ACTIONS BUTTON --}}
                    <div class="col-span-2 flex justify-start md:justify-center items-center gap-2 pt-4 md:pt-0 border-t border-slate-50 md:border-t-0 md:border-l md:border-slate-100 md:pl-3">
                        <a href="{{ route('admin.activities.edit', $activity->id) }}" 
                           class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2.5 md:w-10 md:h-10 rounded-xl bg-slate-50 hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 text-slate-600 hover:text-indigo-600 font-bold transition-all text-xs shadow-2xs"
                           title="Edit Data">
                            <i class="fas fa-edit text-xs"></i>
                            <span class="inline md:hidden font-extrabold">Edit</span>
                        </a>
                        
                        <form action="{{ route('admin.activities.destroy', $activity->id) }}" method="POST" class="flex-1 md:flex-none inline" onsubmit="return confirm('Yakin hapus aktivitas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2.5 md:w-10 md:h-10 rounded-xl bg-slate-50 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 text-slate-600 hover:text-rose-600 font-bold transition-all text-xs shadow-2xs"
                                    title="Hapus Data">
                                <i class="fas fa-trash text-xs"></i>
                                <span class="inline md:hidden font-extrabold">Hapus</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
            @empty
            {{-- EMPTY STATE CARD --}}
            <div class="bg-white rounded-3xl p-16 text-center border border-slate-200 shadow-xs">
                <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-100">
                    <i class="fas fa-images text-2xl"></i>
                </div>
                <h3 class="text-slate-900 font-black text-sm md:text-base">Belum Ada Dokumentasi</h3>
                <p class="text-xs md:text-sm text-slate-400 mt-1 max-w-xs mx-auto font-medium leading-relaxed">
                    Silakan tambahkan foto-foto kegiatan operasional atau dokumentasi baru melalui tombol di atas.
                </p>
            </div>
            @endforelse
        </div>

    </div>
</div>
@endsection