@extends('layouts.app')

@section('page_title', 'Dashboard - BM Garage')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8 text-slate-700">

    {{-- Header Banner Section --}}
    <div class="relative rounded-3xl p-6 lg:p-8 bg-gradient-to-r from-slate-900 to-indigo-950 shadow-sm border border-slate-800 overflow-hidden">
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-cyan-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-indigo-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-start gap-4">
                <div class="text-cyan-400 text-3xl pt-1 hidden sm:block">
                    <i class="fas fa-th-large"></i>
                </div>
                <div>
                    <div class="flex items-center gap-1.5 text-xs font-bold text-indigo-400 uppercase tracking-wider mb-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                        Realtime Analytics
                    </div>
                    <h1 class="text-2xl md:text-3xl font-black tracking-tight text-white">
                        Selamat Datang, <span class="bg-gradient-to-r from-cyan-400 to-indigo-300 bg-clip-text text-transparent">{{ auth()->user()->name }}</span> 👋
                    </h1>
                    <p class="text-slate-400 text-sm mt-2 leading-relaxed">
                        Berikut adalah ringkasan performa mekanis dan finansial BM Garage Anda hari ini.
                    </p>
                </div>
            </div>
            
            <div class="bg-slate-800/50 backdrop-blur-md px-5 py-3 rounded-2xl border border-slate-700 text-center md:text-right shadow-inner flex-shrink-0">
                <span class="text-xs text-cyan-400 font-black uppercase tracking-widest block mb-1">Status Sistem</span>
                <span class="text-white text-sm font-bold inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Semua Mesin Normal
                </span>
            </div>
        </div>
    </div>

    {{-- Stats Cards Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        
        {{-- Total Revenue Card --}}
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-3xl p-6 shadow-sm text-white flex flex-col justify-between relative overflow-hidden group h-full">
            <div class="absolute -right-6 -bottom-6 text-white/5 text-8xl transform group-hover:scale-110 transition-transform">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="flex items-center justify-between mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-indigo-200">Total Pendapatan</span>
                <div class="bg-white/10 p-3 rounded-2xl">
                    <i class="fas fa-wallet text-xl"></i>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black tracking-tighter">Rp {{ number_format($totalRevenue) }}</p>
                <span class="text-xs text-indigo-100 font-black bg-indigo-500/40 border border-indigo-400/30 px-3 py-1 rounded-2xl mt-3 inline-block">
                    <i class="fas fa-check-circle mr-1"></i>Bulan Ini (Selesai)
                </span>
            </div>
        </div>
        
        {{-- Total Transactions Card --}}
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col justify-between hover:border-indigo-100 transition-all group h-full">
            <div class="flex items-center justify-between mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400">Total Transaksi</span>
                <div class="bg-slate-100 text-slate-600 p-3 rounded-2xl group-hover:bg-indigo-50 group-hover:text-indigo-600 transition">
                    <i class="fas fa-receipt text-xl"></i>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black text-slate-900 tracking-tighter">{{ $totalTransactions }}</p>
                <span class="text-sm text-slate-500 mt-1 block">Volume keseluruhan nota</span>
            </div>
        </div>

        {{-- Today Queue Card --}}
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col justify-between hover:border-cyan-200 transition-all group h-full">
            <div class="flex items-center justify-between mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400">Antrean Hari Ini</span>
                <div class="bg-cyan-50 text-cyan-600 p-3 rounded-2xl group-hover:bg-cyan-600 group-hover:text-white transition">
                    <i class="fas fa-tools text-xl"></i>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black text-slate-900 tracking-tighter">
                    {{ $todayTransactions }} <span class="text-base font-medium text-slate-400">Unit</span>
                </p>
                <span class="text-xs text-cyan-700 font-bold bg-cyan-50 px-3 py-1 rounded-2xl mt-3 inline-block">Selesai diservis hari ini</span>
            </div>
        </div>

        {{-- Critical Stock Card --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm flex flex-col justify-between transition-all border {{ $lowStock > 0 ? 'border-rose-200 bg-rose-50/30' : 'border-slate-100 hover:border-slate-200' }} h-full">
            <div class="flex items-center justify-between mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400">Stok Kritis</span>
                <div class="p-3 rounded-2xl {{ $lowStock > 0 ? 'bg-rose-100 text-rose-600' : 'bg-slate-100 text-slate-400' }}">
                    <i class="fas fa-boxes-stacked text-xl"></i>
                </div>
            </div>
            <div>
                <p class="text-3xl font-black tracking-tighter {{ $lowStock > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                    {{ $lowStock }} <span class="text-base font-medium text-slate-400">Item</span>
                </p>
                @if($lowStock > 0)
                    <span class="text-xs text-white font-black bg-rose-600 px-3 py-1 rounded-2xl mt-3 inline-flex items-center gap-1">
                        ⚠️ Butuh Restock
                    </span>
                @else
                    <span class="text-xs text-emerald-700 font-bold bg-emerald-50 px-3 py-1 rounded-2xl mt-3 inline-block">Gudang Aman</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Shortcuts Grid Menu --}}
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900 tracking-tight flex items-center gap-2">
            <i class="fas fa-bolt text-cyan-500"></i> Pintasan Menu Utama
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([
                ['route' => 'transactions.create', 'title' => 'Transaksi Baru', 'desc' => 'Buat invoice servis baru', 'icon' => 'fa-plus', 'color' => 'cyan'],
                ['route' => 'inventory.index', 'title' => 'Stok Suku Cadang', 'desc' => 'Kelola ketersediaan part', 'icon' => 'fa-box', 'color' => 'purple'],
                ['route' => 'reports.index', 'title' => 'Laporan Keuangan', 'desc' => 'Analisis statistik laba', 'icon' => 'fa-chart-line', 'color' => 'amber'],
                ['route' => 'admin.activities.index', 'title' => 'Galeri Aktivitas', 'desc' => 'Dokumentasi hasil kerja', 'icon' => 'fa-images', 'color' => 'rose'],
            ] as $item)
            <a href="{{ route($item['route']) }}" 
               class="bg-white rounded-3xl p-6 border border-slate-100 hover:border-{{ $item['color'] }}-200 hover:shadow-lg transition-all group">
                <div class="w-12 h-12 bg-gradient-to-br from-{{ $item['color'] }}-500 to-{{ $item['color'] }}-600 rounded-2xl flex items-center justify-center text-white shadow-md mb-5">
                    <i class="fas {{ $item['icon'] }} text-xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 group-hover:text-{{ $item['color'] }}-600 transition">{{ $item['title'] }}</h3>
                <p class="text-slate-400 text-sm mt-1">{{ $item['desc'] }}</p>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fas fa-history text-indigo-500"></i> Aktivitas Invoice Terbaru
            </h2>
            <a href="{{ route('transactions.index') }}" 
               class="text-sm font-semibold bg-slate-100 hover:bg-indigo-600 hover:text-white px-5 py-2.5 rounded-2xl transition inline-flex items-center gap-2 self-start sm:self-auto">
                Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        @if(isset($recentTransactions) && $recentTransactions->count() > 0)
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px]">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100">
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">No. Invoice</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Pelanggan</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-wider">Total Biaya</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($recentTransactions as $trx)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    <i class="fas fa-file-invoice text-slate-300 mr-2"></i>{{ $trx->invoice_number }}
                                </td>
                                <td class="px-6 py-4 font-medium text-slate-700">{{ $trx->nama_pelanggan }}</td>
                                <td class="px-6 py-4 text-right font-bold text-slate-900">Rp {{ number_format($trx->total) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-2xl text-xs font-bold border {{ $trx->status == 'completed' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-amber-100 text-amber-700 border-amber-200' }}">
                                        <span class="w-2 h-2 rounded-full mr-1.5 {{ $trx->status == 'completed' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $trx->status == 'completed' ? 'Selesai' : 'Pending' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-100">
                <div class="mx-auto w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center text-3xl text-slate-400 mb-4">
                    <i class="fas fa-folder-open"></i>
                </div>
                <p class="text-slate-600 font-semibold">Belum ada transaksi masuk hari ini.</p>
                <p class="text-slate-400 text-sm mt-1">Semua data pencatatan nota servis pelanggan akan tampil di sini.</p>
            </div>
        @endif
    </div>
</div>
@endsection