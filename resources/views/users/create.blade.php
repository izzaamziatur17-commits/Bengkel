@extends('layouts.app')

@section('page_title', 'Tambah Staff - BM Garage')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-2 space-y-4 text-slate-700 animate-fade-in">
    
    <div class="bg-white p-6 rounded-2xl border border-slate-200 flex flex-row justify-between items-center gap-4 shadow-2xs">
        <div>
            <div class="flex items-center gap-1.5 text-xs font-bold text-indigo-600 uppercase tracking-widest mb-1">
                <i class="fas fa-user-plus"></i> Registrasi Karyawan
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Staff Baru</h1>
            <p class="text-slate-400 text-sm mt-0.5">Daftarkan hak akses masuk atau mekanik baru untuk manajemen internal BM Garage.</p>
        </div>
        
        <a href="{{ route('users.index') }}" class="inline-flex items-center justify-center gap-1.5 text-xs font-bold text-slate-500 hover:text-indigo-600 bg-slate-50 hover:bg-indigo-50 border border-slate-200 px-3.5 py-2 rounded-xl transition shadow-2xs uppercase tracking-wider">
            <i class="fas fa-arrow-left text-[10px]"></i> Kembali
        </a>
    </div>

    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
        @csrf

        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-2xs space-y-6">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fas fa-id-card text-indigo-600"></i> Detail Kredensial & Otoritas Akun
            </h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">
                
                <div class="space-y-1.5">
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-bold">Nama Lengkap Staff</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" 
                               class="w-full border border-slate-200 text-slate-800 font-semibold rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition bg-slate-50/20" 
                               placeholder="Contoh: Maziatur Rohmah" required>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-bold">Alamat Email (Username)</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" 
                               class="w-full border border-slate-200 text-slate-800 font-semibold rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition bg-slate-50/20" 
                               placeholder="Contoh: mazia@bmgarage.com" required>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-bold">Password Akses Masuk</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-key"></i></span>
                        <input type="password" name="password" 
                               class="w-full border border-slate-200 text-slate-800 font-semibold rounded-xl pl-11 pr-4 py-3 text-sm focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition bg-slate-50/20" 
                               placeholder="••••••••" required>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-bold">Hak Akses / Jabatan Pekerjaan</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-4 text-slate-400 text-sm"><i class="fas fa-shield-halved"></i></span>
                        <select name="role" 
                                class="w-full border border-slate-200 text-slate-800 font-semibold rounded-xl pl-11 pr-10 py-3 text-sm bg-slate-50/20 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition appearance-none" required>
                            <option value="cashier">Kasir (Front Desk Teller)</option>
                            <option value="admin">Admin (Pemilik Bengkel)</option>
                        </select>
                        <div class="pointer-events-none absolute right-4 flex items-center text-slate-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="flex items-center justify-end gap-3 shadow-2xs bg-white p-4 rounded-2xl border border-slate-200">
            <a href="{{ route('users.index') }}" 
               class="px-5 py-2.5 border border-slate-200 bg-white hover:bg-slate-50 rounded-xl text-xs font-bold text-slate-400 hover:text-slate-600 transition">
                Batalkan
            </a>
            <button type="submit" 
                    class="bg-[#0B132B] hover:bg-indigo-950 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-sm transition duration-200 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-save text-cyan-400"></i> Simpan Staff Baru
            </button>
        </div>
    </form>
</div>
@endsection