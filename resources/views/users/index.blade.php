@extends('layouts.app')

@section('page_title', 'Manajemen Staff - BM Garage')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-2 space-y-4 text-slate-700 animate-fade-in">
    
    <!-- HEADER WORKSHOP BLOCK -->
    <div class="relative rounded-2xl p-6 bg-[#0B132B] border border-slate-800 overflow-hidden shadow-sm">
        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-indigo-400 uppercase tracking-widest mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span> Otoritas Rumah Kerja
                </div>
                <h1 class="text-2xl font-bold text-white tracking-tight">Manajemen Staff</h1>
                <p class="text-slate-400 text-sm mt-0.5">Kelola mekanik, kasir, dan tingkat hak akses kontrol operasional BM Garage Anda.</p>
            </div>
            <a href="{{ route('users.create') }}" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm px-5 py-3 rounded-xl flex items-center justify-center gap-2 transition duration-200 shadow-sm">
                <i class="fas fa-user-plus text-xs"></i> Tambah Staff Baru
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI SUKSES -->
    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 px-5 py-3 rounded-xl flex items-center gap-3 font-semibold text-sm shadow-2xs">
            <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <!-- TABEL DATA STAFF -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead>
                    <tr class="text-slate-500 text-xs uppercase font-bold tracking-wider bg-slate-50/70 border-b border-slate-200">
                        <th class="px-6 py-4 text-left">Informasi Pengguna</th>
                        <th class="px-6 py-4 text-left">Alamat Email</th>
                        <th class="px-6 py-4 text-center">Hak Akses / Jabatan</th>
                        <th class="px-6 py-4 text-center">Tindakan Otoritas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-50/50 transition duration-150">
                        <!-- Kolom Nama -->
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                
                                <!-- Logika Foto Profil -->
                                @if($user->photo)
                                    <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-xl object-cover shadow-2xs border border-slate-200">
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-[#1C2541] text-white flex items-center justify-center font-bold text-sm uppercase tracking-wider shadow-2xs">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                @endif
                                <!-- End Logika Foto Profil -->

                                <div>
                                    <span class="font-bold text-slate-900 block text-base tracking-tight leading-tight mb-0.5">{{ $user->name }}</span>
                                    <span class="text-xs text-slate-400 font-medium block uppercase tracking-wider">ID Karyawan: #00{{ $user->id }}</span>
                                </div>
                            </div>
                        </td>
                        
                        <!-- Kolom Email -->
                        <td class="px-6 py-5 font-medium text-slate-600 text-sm">
                            <span class="inline-flex items-center gap-2">
                                <i class="fas fa-envelope text-slate-400 text-xs"></i>
                                {{ $user->email }}
                            </span>
                        </td>
                        
                        <!-- Kolom Badge Role -->
                        <td class="px-6 py-5 text-center">
                            @if($user->role == 'admin')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 mr-1.5"></span> Owner / Admin
                                </span>
                            @elseif($user->role == 'cashier')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-cyan-50 text-cyan-700 border border-cyan-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 mr-1.5"></span> Kasir Desk
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span> Teknisi Mekanik
                                </span>
                            @endif
                        </td>
                        
                        <!-- Kolom Aksi -->
                        <td class="px-6 py-5 text-center">
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin mencabut hak akses masuk {{ $user->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white px-3 py-1.5 rounded-xl text-xs font-bold border border-rose-200 transition-all duration-150 inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="fas fa-trash-can text-[11px]"></i> Cabut Akses
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center gap-1.5 text-xs text-slate-400 font-bold uppercase tracking-wider bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200">
                                    <i class="fas fa-lock text-[10px]"></i> Sesi Anda
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection