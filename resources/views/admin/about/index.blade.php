@extends('layouts.app')

@section('page_title', 'Tentang Kami - Dashboard BM Garage')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-6 text-slate-800 animate-fade-in">
    
    {{-- HEADER BLOCK --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-md border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="text-cyan-400 text-3xl pt-1">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    Profil Perusahaan
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Tentang Kami</h1>
                <p class="text-slate-400 text-xs md:text-sm mt-1 font-medium">Pratinjau data profile bengkel BM Garage yang tampil di halaman utama.</p>
            </div>
        </div>
        <div class="shrink-0 sm:self-center">
            <a href="{{ route('admin.about.edit', $about->id) }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2.5 rounded-xl transition text-xs shadow-md shadow-indigo-600/20 uppercase tracking-wide">
                <i class="fas fa-edit text-[10px]"></i> Edit Konten Tentang Kami
            </a>
        </div>
    </div>

    {{-- SUCCESS ALERT NOTIFICATION --}}
    @if(session('success'))
    <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl text-sm font-semibold flex items-center gap-2.5 shadow-2xs">
        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
        <i class="fas fa-check-circle text-emerald-500"></i> {{ session('success') }}
    </div>
    @endif

    {{-- CARD PREVIEW DATA AKTIF --}}
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            {{-- BANNER FOTO --}}
            <div class="lg:col-span-5">
                <div class="p-2 bg-slate-50 rounded-3xl border border-slate-100 w-full shadow-2xs">
                    <div class="aspect-square w-full rounded-2xl overflow-hidden bg-white relative">
                        @if($about->image)
                            <img src="{{ asset('storage/' . $about->image) }}" class="w-full h-full object-cover" alt="Banner BM Garage">
                        @else
                            <div class="w-full h-full bg-slate-100 flex flex-col items-center justify-center text-slate-400">
                                <i class="fas fa-image text-4xl mb-2 text-slate-300"></i>
                                <span class="text-xs font-bold uppercase tracking-wider">Belum Ada Foto Utama</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- KONTEN TEKS & BUBBLE CRUDS --}}
            <div class="lg:col-span-7 space-y-4">
                <div>
                    <span class="inline-flex items-center bg-cyan-50 border border-cyan-100 text-cyan-700 font-extrabold text-[10px] tracking-wider uppercase px-3 py-1 rounded-full mb-2">
                        {{ $about->subtitle ?? 'FILOSOFI KERJA' }}
                    </span>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">{{ $about->title ?? 'Tentang BM Garage' }}</h2>
                </div>

                {{-- PERUBAHAN DISINI: Menambahkan class text-justify --}}
                <p class="text-slate-600 text-sm leading-relaxed whitespace-pre-line font-medium text-justify">
                    {{ $about->description ?? 'Deskripsi profil bengkel belum diisi.' }}
                </p>

                <hr class="border-slate-100 my-2">

                {{-- STATISTIK BUBBLE VIEW --}}
                <div>
                    <div class="text-[11px] uppercase tracking-wider text-slate-400 font-black mb-3">Bubble Counter Statistik Aktif:</div>
                    <div class="flex flex-wrap gap-4">
                        
                        {{-- BUBBLE 1 --}}
                        <div class="p-4 bg-slate-50/70 border border-slate-200 rounded-2xl min-w-[140px] shadow-3xs flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0">
                                <i class="fas fa-chart-pie text-sm"></i>
                            </div>
                            <div>
                                <div class="text-lg font-black text-slate-900 leading-none">{{ $about->stat_count_1 ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-wide">{{ $about->stat_label_1 ?? 'Belum Diatur' }}</div>
                            </div>
                        </div>

                        {{-- BUBBLE 2 --}}
                        <div class="p-4 bg-slate-50/70 border border-slate-200 rounded-2xl min-w-[140px] shadow-3xs flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-cyan-50 flex items-center justify-center text-cyan-600 shrink-0">
                                <i class="fas fa-clock text-sm"></i>
                            </div>
                            <div>
                                <div class="text-lg font-black text-slate-900 leading-none">{{ $about->stat_count_2 ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-wide">{{ $about->stat_label_2 ?? 'Belum Diatur' }}</div>
                            </div>
                        </div>

                        {{-- BUBBLE 3 --}}
                        <div class="p-4 bg-slate-50/70 border border-slate-200 rounded-2xl min-w-[140px] shadow-3xs flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                                <i class="fas fa-wrench text-sm"></i>
                            </div>
                            <div>
                                <div class="text-lg font-black text-slate-900 leading-none">{{ $about->stat_count_3 ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-wide">{{ $about->stat_label_3 ?? 'Belum Diatur' }}</div>
                            </div>
                        </div>

                        {{-- BUBBLE 4 --}}
                        <div class="p-4 bg-slate-50/70 border border-slate-200 rounded-2xl min-w-[140px] shadow-3xs flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 shrink-0">
                                <i class="fas fa-star text-sm"></i>
                            </div>
                            <div>
                                <div class="text-lg font-black text-slate-900 leading-none">{{ $about->stat_count_4 ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase mt-1 tracking-wide">{{ $about->stat_label_4 ?? 'Belum Diatur' }}</div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection