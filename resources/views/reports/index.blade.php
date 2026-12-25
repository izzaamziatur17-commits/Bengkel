@extends('layouts.app')

@section('page_title', 'Laporan & Statistik - BM Garage')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-4 space-y-6 text-slate-700 animate-fade-in">
    
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-2xl p-6 shadow-sm border border-slate-800 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-start gap-4">
            <div class="text-cyan-400 text-3xl pt-1">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div>
                <div class="flex items-center gap-1.5 text-xs font-bold text-indigo-400 uppercase tracking-wider mb-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    Panel Analisis Data
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Laporan & Statistik</h1>
                <p class="text-slate-400 text-sm mt-0.5 font-medium">Analisis riwayat keuangan, performa, dan produktivitas bengkel BM Garage Anda.</p>
            </div>
        </div>
        <div class="shrink-0">
            <a href="{{ route('reports.exportPdf') }}?period={{ $period ?? 'this-month' }}" 
               class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-bold px-5 py-3 rounded-xl transition text-sm shadow-md shadow-rose-600/20 tracking-wide">
                <i class="fas fa-file-pdf text-base"></i> Export Laporan (PDF)
            </a>
        </div>
    </div>

    <div class="flex items-center justify-between border-b border-slate-200 pb-1 flex-wrap gap-3">
        <div class="bg-slate-100 p-1 rounded-xl border border-slate-200/60 inline-flex gap-1">
            <a href="{{ url()->current() }}?period=this-month" 
               class="px-5 py-2 rounded-lg font-bold text-sm transition-all {{ ($period ?? 'this-month') == 'this-month' ? 'bg-white text-indigo-950 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                Bulan Ini
            </a>
            <a href="{{ url()->current() }}?period=last-month" 
               class="px-5 py-2 rounded-lg font-bold text-sm transition-all {{ ($period ?? '') == 'last-month' ? 'bg-white text-indigo-950 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                Bulan Lalu
            </a>
            <a href="{{ url()->current() }}?period=this-year" 
               class="px-5 py-2 rounded-lg font-bold text-sm transition-all {{ ($period ?? '') == 'this-year' ? 'bg-white text-indigo-950 shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                Tahun Ini
            </a>
        </div>
        <div class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5 bg-slate-50 border border-slate-200 px-3 py-1.5 rounded-lg">
            <i class="fas fa-calendar-alt text-indigo-500"></i> Mode Tinjauan: {{ str_replace('-', ' ', $period ?? 'this-month') }}
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- CARD 1: REVENUE (Hanya Menampilkan Transaksi Selesai) -->
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-2xl p-5 shadow-sm text-white flex flex-col justify-between relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-white/5 text-8xl transform group-hover:scale-110 transition-transform">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="flex justify-between items-start mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-indigo-200">Total Pendapatan</span>
                <div class="bg-white/10 p-2.5 rounded-xl text-white">
                    <i class="fas fa-wallet text-lg"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-black tracking-tight">Rp {{ number_format($monthlyRevenue ?? 0) }}</p>
                <p class="text-xs text-indigo-200 font-medium mt-1">Akumulasi sukses dari {{$completedTransactions ?? 0}} transaksi</p>
            </div>
        </div>

        <a href="{{ route('transactions.index') }}" 
           class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex flex-col justify-between hover:border-indigo-200 hover:shadow-md transition group">
            <div class="flex justify-between items-start mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400 group-hover:text-slate-500">Volume Transaksi</span>
                <div class="bg-indigo-50 text-indigo-600 p-2.5 rounded-xl group-hover:bg-indigo-600 group-hover:text-white transition">
                    <i class="fas fa-receipt text-lg"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900 tracking-tight">{{ $totalTransactions ?? 0 }}</p>
                <p class="text-xs font-semibold text-indigo-600 mt-1 inline-flex items-center gap-1">
                    Buka Riwayat Transaksi <i class="fas fa-arrow-right text-[10px]"></i>
                </p>
            </div>
        </a>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex flex-col justify-between">
            <div class="flex justify-between items-start mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400">Rerata Per Nilai Nota</span>
                <div class="bg-cyan-50 text-cyan-700 p-2.5 rounded-xl">
                    <i class="fas fa-calculator text-lg"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-black text-slate-900 tracking-tight">
                    Rp {{ $totalTransactions > 0 ? number_format($monthlyRevenue / $totalTransactions) : 0 }}
                </p>
                <p class="text-xs text-slate-400 font-medium mt-1">Rasio nilai per satu kendaraan</p>
            </div>
        </div>

        <a href="{{ route('transactions.index') }}?status=completed" 
           class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex flex-col justify-between hover:border-emerald-200 hover:shadow-md transition group">
            <div class="flex justify-between items-start mb-6">
                <span class="text-xs font-black uppercase tracking-wider text-slate-400 group-hover:text-slate-500">Transaksi Sukses</span>
                <div class="bg-emerald-50 text-emerald-600 p-2.5 rounded-xl group-hover:bg-emerald-600 group-hover:text-white transition">
                    <i class="fas fa-check-circle text-lg"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-black text-emerald-600 tracking-tight">{{ $completedTransactions ?? 0 }} Done</p>
                <p class="text-xs text-slate-400 font-medium mt-1">Seluruh unit selesai dikerjakan</p>
            </div>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <div class="lg:col-span-8 bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs space-y-4">
            <div class="flex justify-between items-center border-b border-slate-50 pb-3">
                <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fas fa-chart-line text-indigo-500"></i> Tren Grafik Pendapatan Berkala
                </h2>
                <span class="text-xs font-bold bg-slate-100 text-slate-500 px-2.5 py-1 rounded-md">Denominasi Rupiah (IDR)</span>
            </div>
            <div class="relative w-full h-[400px]">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-5">
            
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs flex-1 flex flex-col">
                <div class="flex items-center gap-2 font-extrabold text-slate-900 text-base border-b border-slate-50 pb-3 mb-3">
                    <i class="fas fa-box text-cyan-500"></i> Sparepart Terlaris
                </div>
                
                <div class="flex-1 flex flex-col justify-center">
                    @if($topSpareparts->count() > 0)
                        <div class="divide-y divide-slate-100">
                            @foreach($topSpareparts as $part)
                            <div class="flex justify-between items-center py-2.5 first:pt-0 last:pb-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                    <span class="font-bold text-sm text-slate-700 tracking-tight">{{ $part->nama_part }}</span>
                                </div>
                                <span class="text-sm font-black bg-teal-50 text-teal-700 px-2.5 py-1 rounded-lg border border-teal-100/60">{{ $part->total_qty }} Pcs</span>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-slate-400">
                            <i class="fas fa-cubes text-3xl mb-1.5 text-slate-200"></i>
                            <p class="text-sm font-semibold">Belum ada riwayat penjualan item</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-2xs">
                <div class="flex items-center gap-2 font-extrabold text-slate-900 text-base border-b border-slate-50 pb-3 mb-3">
                    <i class="fas fa-brain text-indigo-500"></i> Ringkasan Insight Evaluasi
                </div>
                <div class="space-y-3">
                    <div class="p-3.5 bg-indigo-50/70 border border-indigo-100/70 rounded-xl flex items-start gap-2.5">
                        <i class="fas fa-arrow-circle-up text-indigo-600 text-base mt-0.5"></i>
                        <div>
                            <h4 class="text-xs font-black uppercase text-indigo-950 tracking-wider">Performa Finansial</h4>
                            <p class="text-sm text-indigo-900 font-semibold mt-0.5">Pendapatan kas BM Garage pada periode berjalan dinilai stabil dan berkinerja baik.</p>
                        </div>
                    </div>
                    <div class="p-3.5 bg-emerald-50/70 border border-emerald-100/70 rounded-xl flex items-start gap-2.5">
                        <i class="fas fa-check-circle text-emerald-600 text-base mt-0.5"></i>
                        <div>
                            <h4 class="text-xs font-black uppercase text-emerald-950 tracking-wider">Efisiensi Kerja Bengkel</h4>
                            <p class="text-sm text-emerald-900 font-semibold mt-0.5"><span class="font-bold">{{ $completedTransactions }} transaksi</span> tuntas dikerjakan tanpa keluhan balik mekanik.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart');
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($revenueData->pluck('date')),
            datasets: [{
                label: 'Pendapatan Harian',
                data: @json($revenueData->pluck('revenue')),
                borderColor: '#4F46E5', // Indigo-600 primary line
                backgroundColor: 'rgba(79, 70, 229, 0.05)',
                borderWidth: 3.5,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4F46E5',
                pointBorderWidth: 2.5,
                pointRadius: 4.5,
                pointHoverRadius: 6.5,
                tension: 0.35,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A', // Slate-900 tooltips
                    padding: 12,
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 15, weight: 'black' },
                    callbacks: {
                        label: function(context) {
                            return ' ' + new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.raw);
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#F1F5F9' },
                    ticks: {
                        font: { size: 11, weight: '600' },
                        color: '#64748B',
                        callback: function(value) {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                            if (value >= 1000) return 'Rp ' + (value / 1000) + ' Rb';
                            return 'Rp ' + value;
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { size: 11, weight: '600' },
                        color: '#64748B'
                    }
                }
            }
        }
    });
</script>
@endsection