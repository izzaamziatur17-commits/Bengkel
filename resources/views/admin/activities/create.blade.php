@extends('layouts.app')

@section('page_title', 'Tambah Foto Aktivitas - BM Garage')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6 space-y-6 text-slate-800 animate-fade-in">
    
    {{-- HEADER WORKSHOP BLOCK --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-md border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="text-cyan-400 text-3xl pt-1">
                <i class="fas fa-camera"></i>
            </div>
            <div>
                <div class="flex items-center gap-1.5 text-[10px] font-bold text-indigo-400 uppercase tracking-wider mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    Konten Halaman Depan
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">
                    Tambah Foto Aktivitas
                </h1>
                <p class="text-slate-400 text-xs md:text-sm mt-1 font-medium">
                    Unggah dokumentasi galeri baru ke Company Profile bengkel BM Garage
                </p>
            </div>
        </div>
        <div class="shrink-0 sm:self-center">
            <a href="{{ route('admin.activities.index') }}" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/10 text-white font-bold px-4 py-2.5 rounded-xl transition text-xs shadow-2xs backdrop-blur-xs">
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
    <form action="{{ route('admin.activities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs space-y-6">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold text-sm border-b border-slate-50 pb-3">
                <i class="fas fa-plus-circle text-indigo-500"></i> Data Dokumentasi Baru
            </div>

            {{-- JUDUL FOTO --}}
            <div>
                <label for="title" class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">
                    Judul Foto <span class="text-rose-500">*</span>
                </label>
                <div class="relative flex items-center">
                    <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-file-signature"></i></span>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" 
                           class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl pl-11 pr-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30" 
                           placeholder="Contoh: Perbaikan Mesin Matic Honda" required>
                </div>
            </div>

            {{-- UPLOAD MEDIA & PREVIEW GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-end">
                {{-- PRATINJAU MEDIA --}}
                <div class="md:col-span-4 space-y-2">
                    <label class="block text-[11px] uppercase tracking-wider text-slate-400 font-black">Pratinjau Media</label>
                    <div class="p-1.5 bg-slate-50 border border-slate-100 rounded-2xl shadow-2xs w-full">
                        <div id="previewContainer" class="aspect-video bg-white border border-dashed border-slate-200 rounded-xl overflow-hidden flex flex-col items-center justify-center p-4 text-center transition-all duration-300">
                            <i id="previewIcon" class="fas fa-image text-slate-300 text-2xl mb-1"></i>
                            <span id="previewText" class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Belum ada file</span>
                            <img id="imagePreview" src="#" alt="Pratinjau Foto" class="hidden w-full h-full object-cover rounded-lg shadow-2xs" />
                        </div>
                    </div>
                </div>

                {{-- FILE INPUT --}}
                <div class="md:col-span-8 space-y-2">
                    <label for="image" class="block text-[11px] uppercase tracking-wider text-slate-400 font-black">
                        Pilih File Foto <span class="text-rose-500">*</span>
                    </label>
                    <div class="p-4 border border-dashed border-slate-200 rounded-2xl bg-slate-50/30 space-y-1.5">
                        <input type="file" name="image" id="image" accept="image/*" 
                               class="w-full text-slate-500 font-semibold text-sm file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition shadow-2xs cursor-pointer" required>
                        <p class="text-[11px] text-slate-400 font-semibold">Format didukung: JPG, JPEG, PNG. Maksimal ukuran file 2MB.</p>
                    </div>
                </div>
            </div>

            {{-- DESKRIPSI DETAIL --}}
            <div>
                <label for="description" class="block text-[11px] uppercase tracking-wider text-slate-400 font-black mb-2">Deskripsi Detail Kegiatan</label>
                <textarea name="description" id="description" rows="4" 
                          class="w-full border border-slate-200 text-slate-800 font-semibold rounded-2xl px-4 py-3.5 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50/50 transition text-sm bg-slate-50/30 resize-none" 
                          placeholder="Masukkan penjelasan singkat mengenai dokumentasi foto aktivitas bengkel tersebut...">{{ old('description') }}</textarea>
            </div>
        </div>

        {{-- FOOTER BUTTON CONTROLS --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.activities.index') }}" 
               class="px-6 py-3 border border-slate-200 bg-white rounded-xl font-bold text-slate-400 hover:text-slate-600 transition text-xs shadow-2xs">
                Batal
            </a>
            <button type="submit" 
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-bold transition text-xs shadow-md shadow-indigo-600/10 flex items-center gap-1.5 tracking-wide">
                <i class="fas fa-save text-[10px] text-cyan-300"></i> Simpan Foto
            </button>
        </div>
    </form>
</div>

<script>
    // Live Image Preview Handler
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewImage = document.getElementById('imagePreview');
        const previewIcon = document.getElementById('previewIcon');
        const previewText = document.getElementById('previewText');
        const previewContainer = document.getElementById('previewContainer');

        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.classList.remove('hidden');
                
                // Sembunyikan placeholder bawaan
                previewIcon.classList.add('hidden');
                previewText.classList.add('hidden');
                
                // Modifikasi style container saat gambar dimuat
                previewContainer.classList.remove('border-dashed', 'border-slate-200', 'p-4');
                previewContainer.classList.add('border-solid', 'border-slate-100', 'p-0');
            }
            
            reader.readAsDataURL(file);
        } else {
            // Reset state jika pemilihan dibatalkan
            previewImage.src = "#";
            previewImage.classList.add('hidden');
            previewIcon.classList.remove('hidden');
            previewText.classList.remove('hidden');
            previewContainer.classList.add('border-dashed', 'border-slate-200', 'p-4');
            previewContainer.classList.remove('border-solid', 'border-slate-100', 'p-0');
        }
    });
</script>
@endsection