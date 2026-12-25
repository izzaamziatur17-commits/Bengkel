@extends('public.layouts.landing')

@section('page_title', 'Semua Suku Cadang - MotoFix Pro')

@section('content')
<div class="min-h-screen bg-slate-50 py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-slate-900">Semua Suku Cadang</h1>
            <p class="text-slate-500 mt-3">Daftar lengkap suku cadang berkualitas yang tersedia</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @forelse($spareParts as $part)
                <div class="bg-white border border-slate-200 rounded-3xl overflow-hidden hover:shadow-xl transition-all group">
                    <div class="aspect-square bg-slate-100 flex items-center justify-center p-8">
                        @if($part->icon && file_exists(public_path('storage/' . $part->icon)))
                            <img src="{{ asset('storage/' . $part->icon) }}" 
                                 class="max-h-full max-w-full object-contain group-hover:scale-110 transition-transform" 
                                 alt="{{ $part->nama_part }}">
                        @else
                            <i class="fas fa-cubes text-7xl text-slate-300"></i>
                        @endif
                    </div>
                    <div class="p-5 text-center">
                        <h4 class="font-semibold text-slate-900 line-clamp-2 mb-2">{{ $part->nama_part }}</h4>
                        
                        @if($part->kategori)
                            <span class="text-xs bg-teal-100 text-teal-700 px-3 py-1 rounded-full inline-block mb-3">
                                {{ $part->kategori }}
                            </span>
                        @endif

                        @if($part->harga_jual)
                            <div class="text-teal-600 font-bold text-lg">
                                Rp {{ number_format($part->harga_jual, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center py-12 text-slate-500">Belum ada data suku cadang.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Floating Back Button -->
<a href="{{ url('/') }}#sukucadang" 
   class="fixed bottom-8 right-8 bg-teal-600 hover:bg-teal-700 text-white p-4 rounded-full shadow-xl shadow-teal-600/30 flex items-center gap-2 transition-all hover:scale-105">
    <i class="fas fa-arrow-left"></i>
    <span class="font-medium">Kembali</span>
</a>
@endsection