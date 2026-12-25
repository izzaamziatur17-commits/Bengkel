@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6 space-y-6 text-slate-800">
    
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold flex items-center gap-2.5 shadow-sm">
        <i class="fas fa-check-circle text-emerald-500 text-base"></i> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
        <h1 class="text-xl font-bold text-slate-900 mb-6">Kelola Tentang Kami - BM Garage</h1>
        
        <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf
            @method('PUT')

            {{-- FOTO UTAMA (KIRI) --}}
            <div class="lg:col-span-4 space-y-3">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider">Foto Utama (Banner)</label>
                <div class="p-2 bg-slate-50 rounded-2xl border border-slate-200">
                    <div class="aspect-square w-full rounded-xl overflow-hidden bg-white flex items-center justify-center relative border border-slate-100">
                        @if($about->image)
                            <img id="imagePreview" src="{{ asset('storage/' . $about->image) }}" class="w-full h-full object-cover">
                        @else
                            <div id="placeholder" class="text-center p-4">
                                <i class="fas fa-image text-4xl text-slate-300 mb-2"></i>
                                <p class="text-xs text-slate-400 font-medium">Belum Ada Foto</p>
                            </div>
                            <img id="imagePreview" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                </div>
                <input type="file" name="image" id="imageInput" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition cursor-pointer">
            </div>

            {{-- DETAIL KOMPONEN KONTEN (KANAN) --}}
            <div class="lg:col-span-8 space-y-5">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Teks Badge Atas</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $about->subtitle) }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:border-indigo-500 focus:outline-none bg-slate-50/50">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Utama <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $about->title) }}" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-bold focus:border-indigo-500 focus:outline-none bg-slate-50/50" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Deskripsi Utama <span class="text-rose-500">*</span></label>
                    <textarea name="description" rows="4" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-medium focus:border-indigo-500 focus:outline-none bg-slate-50/50 resize-none" required>{{ old('description', $about->description) }}</textarea>
                </div>

                {{-- SECTION 4 COUNTER STATISTIK --}}
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-4">
                    <span class="block text-xs font-bold text-slate-600 uppercase tracking-wider">
                        <i class="fas fa-chart-bar text-indigo-500 mr-1"></i> Data Counter Statistik Lapangan
                    </span>
                    
                    {{-- Grid 4 Kolom Sejajar --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="p-3 bg-white border border-slate-200 rounded-xl space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase">Statistik 1</label>
                            <input type="text" name="stat_count_1" value="{{ old('stat_count_1', $about->stat_count_1 ?? '') }}" placeholder="Contoh: 100%" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-bold focus:outline-none focus:border-indigo-500">
                            <input type="text" name="stat_label_1" value="{{ old('stat_label_1', $about->stat_label_1 ?? '') }}" placeholder="Label Teks" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-600 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="p-3 bg-white border border-slate-200 rounded-xl space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase">Statistik 2</label>
                            <input type="text" name="stat_count_2" value="{{ old('stat_count_2', $about->stat_count_2 ?? '') }}" placeholder="Contoh: 500+" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-bold focus:outline-none focus:border-indigo-500">
                            <input type="text" name="stat_label_2" value="{{ old('stat_label_2', $about->stat_label_2 ?? '') }}" placeholder="Label Teks" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-600 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="p-3 bg-white border border-slate-200 rounded-xl space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase">Statistik 3</label>
                            <input type="text" name="stat_count_3" value="{{ old('stat_count_3', $about->stat_count_3 ?? '') }}" placeholder="Contoh: 10+" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-bold focus:outline-none focus:border-indigo-500">
                            <input type="text" name="stat_label_3" value="{{ old('stat_label_3', $about->stat_label_3 ?? '') }}" placeholder="Label Teks" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-600 focus:outline-none focus:border-indigo-500">
                        </div>

                        <div class="p-3 bg-white border border-slate-200 rounded-xl space-y-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase">Statistik 4</label>
                            <input type="text" name="stat_count_4" value="{{ old('stat_count_4', $about->stat_count_4 ?? '') }}" placeholder="Contoh: 4.9" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs font-bold focus:outline-none focus:border-indigo-500">
                            <input type="text" name="stat_label_4" value="{{ old('stat_label_4', $about->stat_label_4 ?? '') }}" placeholder="Label Teks" class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-600 focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <div class="flex justify-end pt-2">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 rounded-xl text-xs uppercase tracking-wider transition shadow-md shadow-indigo-600/10">
                        <i class="fas fa-save mr-1.5"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Script Live Preview Gambar
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('placeholder');
        if(file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                if(placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection