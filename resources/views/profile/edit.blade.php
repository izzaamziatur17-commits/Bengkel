@extends('layouts.app')

@section('page_title', 'Profil Saya')

@section('content')
<div class="w-full px-4 py-2">
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <!-- BAGIAN KARTU PROFIL KIRI -->
        <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-br from-[#0B132B] to-[#1C2541] h-20 relative"></div>
            
            <div class="px-5 pb-5 text-center relative">
                <div class="flex justify-center -mt-10 mb-3 relative z-10">
                    <div class="relative group">
                        
                        <!-- Avatar / Foto Profil -->
                        <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-white shadow-md bg-slate-200 cursor-pointer transition duration-300 group-hover:scale-105 group-hover:ring-4 group-hover:ring-indigo-500/20"
                             onclick="showImageModal()">
                            @if(auth()->user()->photo)
                                <img src="{{ asset('storage/' . auth()->user()->photo) }}" id="preview" class="w-full h-full object-cover">
                            @else
                                <div id="preview" class="w-full h-full flex items-center justify-center text-4xl bg-slate-100">👤</div>
                            @endif
                        </div>

                        <!-- Tombol Ubah Foto (Kanan Bawah) -->
                        <label for="photo" class="absolute bottom-0 right-0 w-7 h-7 bg-indigo-600 hover:bg-indigo-500 text-white rounded-full flex items-center justify-center shadow cursor-pointer transition transform hover:scale-110 z-20">
                            <i class="fas fa-camera text-xs"></i>
                        </label>

                        <!-- Tombol Hapus Foto (Kiri Bawah) - Hanya muncul jika ada foto -->
                        @if(auth()->user()->photo)
                            <form action="{{ route('profile.photo.delete') }}" method="POST" class="absolute bottom-0 left-0 z-20">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')" class="w-7 h-7 bg-rose-600 hover:bg-rose-500 text-white rounded-full flex items-center justify-center shadow cursor-pointer transition transform hover:scale-110" title="Hapus Foto">
                                    <i class="fas fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        @endif

                    </div>
                </div>

                <h3 class="text-base font-black text-slate-800 tracking-tight leading-none">{{ auth()->user()->name }}</h3>
                <p class="text-xs text-slate-400 mt-1 font-medium break-all">{{ auth()->user()->email }}</p>
                
                <div class="mt-3.5 pt-3.5 border-t border-slate-50 flex justify-center items-center gap-2">
                    <span class="px-2.5 py-1 bg-indigo-50 border border-indigo-100 text-indigo-600 text-[10px] font-black uppercase tracking-wider rounded-md">
                        {{ auth()->user()->role ?? 'Admin' }}
                    </span>
                    <span class="inline-flex items-center text-[10px] bg-emerald-50 border border-emerald-100 text-emerald-600 px-2.5 py-1 rounded-md font-bold">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full mr-1.5 animate-pulse"></span> Aktif
                    </span>
                </div>
            </div>
        </div>

        <!-- BAGIAN FORMULIR KANAN -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            
            <div class="bg-[#0B132B] px-6 py-4 flex items-center gap-3 border-b border-slate-800">
                <div class="w-8 h-8 bg-indigo-500/10 rounded-lg flex items-center justify-center border border-indigo-500/20">
                    <i class="fas fa-user-cog text-indigo-400 text-sm"></i>
                </div>
                <div>
                    <h2 class="text-sm font-black text-white tracking-wide">Informasi Akun Lengkap</h2>
                    <p class="text-[10px] text-slate-400">Pastikan nomor telepon dan email Anda tetap aktif</p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <input type="file" name="photo" id="photo" accept="image/*" class="hidden" onchange="previewImage(event)">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-indigo-500">
                                <i class="fas fa-user text-xs"></i>
                            </span>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" 
                                   class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-xs text-slate-700 font-semibold bg-slate-50/50 focus:bg-white focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 transition"
                                   placeholder="Masukkan nama lengkap">
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nomor Telepon / HP</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-indigo-500">
                                <i class="fas fa-phone text-xs"></i>
                            </span>
                            <input type="text" name="no_hp" value="{{ auth()->user()->no_hp ?? '' }}" 
                                   class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-xs text-slate-700 font-semibold bg-slate-50/50 focus:bg-white focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 transition"
                                   placeholder="Contoh: 085781603684">
                        </div>
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider">Alamat Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-indigo-500">
                                <i class="fas fa-envelope text-xs"></i>
                            </span>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" 
                                   class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-xs text-slate-700 font-semibold bg-slate-50/50 focus:bg-white focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 transition"
                                   placeholder="alamat@email.com">
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="w-full md:w-auto md:px-6 bg-gradient-to-r from-[#0B132B] to-indigo-800 hover:from-[#1C2541] hover:to-indigo-700 text-white font-bold py-2.5 rounded-xl text-xs tracking-wide transition shadow-sm active:scale-[0.99] flex items-center justify-center gap-1.5">
                        <i class="fas fa-save text-[11px]"></i> Simpan Perubahan Profil
                    </button>
                </div>
            
                <div class="border-t border-slate-200 mt-6 pt-6">
                    @php
                        $complete=0;
                        if(auth()->user()->name) $complete+=25;
                        if(auth()->user()->email) $complete+=25;
                        if(auth()->user()->no_hp) $complete+=25;
                        if(auth()->user()->photo) $complete+=25;
                    @endphp
                    <h3 class="text-sm font-bold text-slate-700 mb-4">Ringkasan Akun</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                            <div class="text-xs text-slate-500">Role</div>
                            <div class="font-bold text-indigo-700">{{ auth()->user()->role ?? 'Admin' }}</div>
                        </div>
                        <div class="bg-emerald-50 rounded-xl p-4 border border-emerald-100">
                            <div class="text-xs text-slate-500">Status</div>
                            <div class="font-bold text-emerald-700">Aktif</div>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-4 border border-amber-100">
                            <div class="text-xs text-slate-500">Profil</div>
                            <div class="font-bold text-amber-700">{{ $complete }}%</div>
                        </div>
                    </div>
                    <div class="mt-5 bg-slate-50 rounded-xl border p-4">
                        <div class="flex justify-between text-sm"><span>Email</span><span class="font-semibold">{{ auth()->user()->email }}</span></div>
                        <div class="flex justify-between text-sm mt-2"><span>Bergabung</span><span class="font-semibold">{{ auth()->user()->created_at->format('d M Y') }}</span></div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<div id="imageModal" class="hidden fixed inset-0 bg-[#0B132B]/80 backdrop-blur-xs items-center justify-center z-50 transition-opacity">
    <div class="relative max-w-sm w-full mx-4">
        <button onclick="closeModal()" class="absolute -top-2 -right-2 bg-white text-slate-800 w-7 h-7 rounded-full flex items-center justify-center shadow-lg text-xs font-bold hover:bg-slate-50 transition">✕</button>
        <img id="modalImage" src="" class="w-full h-auto rounded-xl shadow-2xl border-4 border-white">
    </div>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const preview = document.getElementById('preview');
        if (preview.tagName === 'IMG') {
            preview.src = reader.result;
        } else {
            const img = document.createElement('img');
            img.src = reader.result;
            img.id = 'preview';
            img.className = "w-full h-full object-cover";
            preview.parentNode.replaceChild(img, preview);
        }
    }
    if(event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

function showImageModal() {
    const preview = document.getElementById('preview');
    if (preview && preview.tagName === 'IMG') {
        document.getElementById('modalImage').src = preview.src;
        const modal = document.getElementById('imageModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function closeModal() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target.id === 'imageModal') {
        closeModal();
    }
});
</script>
@endsection