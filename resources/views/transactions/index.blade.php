@extends('layouts.app')

@section('page_title', 'Manajemen Transaksi - BM Garage')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-4 space-y-6 text-slate-700 animate-fade-in">
    
    {{-- Header Section --}}
    <div class="relative rounded-2xl p-6 bg-[#0B132B] border border-slate-800 overflow-hidden shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-cyan-400 flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-th-large"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-indigo-400 uppercase tracking-widest mb-1">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span> Realtime Analytics
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight flex items-center gap-2">
                    Manajemen Transaksi
                </h1>
                <p class="text-slate-400 text-sm mt-1">Berikut adalah ringkasan performa mekanis dan finansial BM Garage hari ini.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3 w-full md:w-auto justify-between md:justify-end shrink-0">
            <div class="border border-slate-800 bg-[#111A35] px-4 py-2 rounded-xl text-right hidden sm:block">
                <span class="block text-xs font-bold text-cyan-400 uppercase tracking-wider">Status Sistem</span>
                <span class="text-xs font-bold text-white flex items-center gap-1.5 mt-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Sistem BM Garage Normal
                </span>
            </div>
            <a href="{{ route('transactions.create') }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-3 rounded-xl shadow-sm text-sm uppercase tracking-wider transition">
                <i class="fas fa-plus text-cyan-300"></i> Transaksi Baru
            </a>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-50 border border-slate-100 text-slate-600 flex items-center justify-center text-lg font-bold"><i class="fas fa-list-check"></i></div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Data</p>
                <p class="text-xl font-black text-slate-800 mt-0.5">{{ $totalInvoice }} Invoice</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center text-lg font-bold"><i class="fas fa-clock-rotate-left"></i></div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending Kerja</p>
                <p class="text-xl font-black text-amber-600 mt-0.5">{{ $pendingCount }} Ambil</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center text-lg font-bold"><i class="fas fa-circle-check"></i></div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Selesai (Completed)</p>
                <p class="text-xl font-black text-emerald-600 mt-0.5">{{ $completedCount }} Nota</p>
            </div>
        </div>
    </div>

    {{-- Search & Filter Controls --}}
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-2xs flex flex-col md:flex-row items-center gap-4">
        <div class="relative w-full md:flex-1 group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                <i class="fas fa-search text-sm"></i>
            </span>
            <input type="text" id="tableSearch" placeholder="Cari nomor invoice, pelanggan, atau nomor plat..." 
                   class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 text-sm placeholder-slate-400 font-medium focus:outline-none focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-50 transition">
        </div>
        <div class="flex gap-1.5 p-1.5 bg-slate-100 rounded-xl w-full md:w-auto border border-slate-200/60">
            <button class="filter-btn active-filter flex-1 md:flex-none px-5 py-2 rounded-lg text-xs font-bold tracking-wide transition uppercase" data-filter="all">
                <i class="fas fa-th-large mr-1.5 opacity-70"></i> Semua
            </button>
            <button class="filter-btn flex-1 md:flex-none px-5 py-2 rounded-lg text-xs font-bold tracking-wide transition uppercase" data-filter="pending">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block mr-1.5"></span> Pending
            </button>
            <button class="filter-btn flex-1 md:flex-none px-5 py-2 rounded-lg text-xs font-bold tracking-wide transition uppercase" data-filter="completed">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block mr-1.5"></span> Selesai
            </button>
        </div>
    </div>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-xs shadow-sm">
                <i class="fas fa-check"></i>
            </div>
            <p class="text-sm font-bold">{{ session('success') }}</p>
        </div>
    @endif

    {{-- Empty State --}}
    @if($transactions->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-slate-200 shadow-2xs flex flex-col items-center max-w-md mx-auto mt-6">
            <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center text-2xl mb-4 border border-slate-100">
                <i class="fas fa-receipt"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Belum Ada Transaksi</h3>
            <p class="text-slate-400 text-xs mt-1 max-w-xs">Mulai buat invoice servis pelanggan BM Garage pertama Anda sekarang!</p>
            <a href="{{ route('transactions.create') }}" class="mt-4 bg-[#0B132B] text-xs font-bold px-5 py-3 rounded-xl uppercase tracking-wider shadow-sm transition hover:bg-indigo-950 text-white">
                Buat Transaksi Pertama
            </a>
        </div>
    @else
        {{-- Data Table Section --}}
        <div class="space-y-6" id="transactionGroupsContainer">
            @php
                $groupedTransactions = $transactions->groupBy('tanggal');
            @endphp

            @foreach($groupedTransactions as $tanggal => $listTrx)
            <div class="date-group-wrapper space-y-3">
                <div class="flex items-center gap-3 px-1">
                    <div class="bg-slate-800 text-white text-xs font-black px-3 py-1.5 rounded-lg shadow-xs tracking-wider uppercase flex items-center gap-1.5">
                        <i class="far fa-calendar-alt text-cyan-400"></i>
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                    </div>
                    <span class="text-xs text-slate-400 font-bold">({{ $listTrx->count() }} Data)</span>
                    <div class="h-px bg-slate-200 flex-1"></div>
                </div>

                <div class="bg-white rounded-2xl shadow-2xs border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[950px] border-collapse">
                            <thead>
                                <tr class="text-slate-400 text-xs font-bold uppercase tracking-widest bg-slate-50 border-b border-slate-200">
                                    <th class="px-6 py-4 text-left w-[22%]">No. Invoice</th>
                                    <th class="px-6 py-4 text-left w-[22%]">Pelanggan</th>
                                    <th class="px-6 py-4 text-left w-[18%]">Plat Nomor</th>
                                    <th class="px-6 py-4 text-right w-[16%]">Total Biaya</th>
                                    <th class="px-6 py-4 text-center w-[14%]">Status Kerja</th>
                                    <th class="px-6 py-4 text-center w-[8%]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700 text-sm font-semibold">
                                @foreach($listTrx as $trx)
                                <tr class="transaction-row hover:bg-slate-50/60 transition duration-150 group" data-status="{{ $trx->status }}">
                                    <td class="px-6 py-4 font-bold text-slate-900 group-hover:text-indigo-600 transition-colors search-target-invoice">
                                        <span class="inline-flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-md bg-slate-50 text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 flex items-center justify-center text-xs border border-slate-100"><i class="fas fa-file-invoice"></i></div>
                                            {{ $trx->invoice_number }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600 font-bold search-target-name">{{ $trx->nama_pelanggan }}</td>
                                    <td class="px-6 py-4 search-target-plat">
                                        <span class="inline-flex items-center bg-slate-950 text-white font-mono text-xs font-bold px-2.5 py-1 rounded border border-slate-800 tracking-wider">
                                            {{ $trx->plat_kendaraan }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-slate-900">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                                    
                                    <td class="px-6 py-4 text-center">
                                        <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST" class="inline-flex status-form" data-id="{{ $trx->id }}">
                                            @csrf
                                            @method('PATCH')
                                            <div class="relative inline-block select-wrapper">
                                                
                                                {{-- Tambahkan logika warna dinamis Tailwind di dalam atribut class --}}
                                                <select name="status" 
                                                        class="change-status pl-3 pr-7 py-1.5 rounded-lg text-xs font-bold border transition-colors appearance-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500/20
                                                        {{ $trx->status == 'completed' ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100' }}">
                                                    
                                                    {{-- Beri warna putih pada opsi agar dropdown list tetap bersih saat dibuka --}}
                                                    <option value="cancel" {{ $trx->status == 'cancel' ? 'selected' : '' }} class="bg-white text-slate-700 font-semibold">Cancel</option>
                                                    <option value="pending" {{ $trx->status == 'pending' ? 'selected' : '' }} class="bg-white text-slate-700 font-semibold">Pending</option>
                                                    <option value="completed" {{ $trx->status == 'completed' ? 'selected' : '' }} class="bg-white text-slate-700 font-semibold">Completed</option>
                                                </select>
                                                
                                                {{-- Warna ikon panah juga disesuaikan dengan status --}}
                                                <div class="status-icon pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-[10px] opacity-70 {{ $trx->status == 'completed' ? 'text-emerald-700' : 'text-amber-700' }}">
                                                    <i class="fas fa-chevron-down"></i>
                                                </div>
                                            </div>
                                        </form>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- Tombol Detail --}}
                                            <a href="{{ route('transactions.edit', $trx) }}" 
                                            class="inline-flex items-center justify-center gap-1 bg-white hover:bg-slate-50 text-slate-500 hover:text-slate-700 px-3 py-1.5 rounded-lg font-bold text-xs uppercase tracking-wider transition border border-slate-200 shadow-2xs">
                                                Detail
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    .filter-btn { background: transparent; color: #94a3b8; }
    .filter-btn:hover { color: #475569; }
    .active-filter { background: #ffffff !important; color: #4f46e5 !important; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    
    // LIVE SEARCH & FILTER (tetap sama)
    $("#tableSearch").on("keyup", function() {
        filterTable();
    });

    $(".filter-btn").on("click", function() {
        $(".filter-btn").removeClass("active-filter");
        $(this).addClass("active-filter");
        filterTable();
    });

    function filterTable() {
        var searchValue = $("#tableSearch").val().toLowerCase();
        var activeStatus = $(".filter-btn.active-filter").data("filter");

        $(".date-group-wrapper").each(function() {
            var dateGroup = $(this);
            var visibleRowsInGroup = 0;

            dateGroup.find(".transaction-row").each(function() {
                var row = $(this);
                var invoiceText = row.find(".search-target-invoice").text().toLowerCase();
                var nameText = row.find(".search-target-name").text().toLowerCase();
                var platText = row.find(".search-target-plat").text().toLowerCase();
                var rowStatus = row.data("status");

                var matchesSearch = invoiceText.indexOf(searchValue) > -1 || 
                                    nameText.indexOf(searchValue) > -1 || 
                                    platText.indexOf(searchValue) > -1;
                                    
                var matchesStatus = (activeStatus === "all") || (rowStatus === activeStatus);

                if (matchesSearch && matchesStatus) {
                    row.show();
                    visibleRowsInGroup++;
                } else {
                    row.hide();
                }
            });

            if (visibleRowsInGroup > 0) {
                dateGroup.show();
            } else {
                dateGroup.hide();
            }
        });
    }

    // AJAX UPDATE STATUS
    $('.change-status').on('change', function() {
        var selectElement = $(this);
        var form = selectElement.closest('.status-form');
        var status = selectElement.val();

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function(response) {
                if(response.success) {
                    selectElement.closest(".transaction-row").data("status", status);
                }
            },
            error: function() {
                console.log('Gagal update status');
            },
            complete: function() {
                selectElement.removeClass('opacity-50').prop('disabled', false);
            }
        });
    });
});
</script>
@endsection