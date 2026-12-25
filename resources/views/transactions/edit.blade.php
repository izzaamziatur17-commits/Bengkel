@extends('layouts.app')

@section('page_title', 'Detail Transaksi - BM Garage')

@section('content')
<style>
    /* ==========================================
       1. TAMPILAN KHUSUS PRINT (SAAT DICETAK)
       ========================================== */
    @media print {
        /* Sembunyikan seluruh struktur admin dashboard */
        body *, html *, header, nav, aside, main, div, table, form, section {
            visibility: hidden !important;
        }
        
        /* Tampilkan HANYA kontainer nota struk beserta seluruh isinya */
        .nota-thermal-wrapper, .nota-thermal-wrapper * {
            visibility: visible !important;
        }

        /* Atur layout cetakan agar rapi di kertas standar / PDF */
        .nota-thermal-wrapper {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            max-width: 190mm !important; /* Standar cetak invoice bersih hvs/A4/A5 */
            margin: 0 auto !important;
            padding: 10mm 15mm !important;
            background: #fff !important;
            color: #000 !important;
            font-family: 'Courier New', Courier, monospace !important; /* Font struk khas kasir sesuai gambar */
            display: block !important;
        }

        /* Hilangkan margin otomatis browser (tanggal, judul web di ujung kertas) */
        @page {
            margin: 5mm;
        }
    }

    /* ==========================================
       2. TAMPILAN MONITOR LAYAR BIASA
       ========================================== */
    .nota-thermal-wrapper {
        display: none; /* Sembunyikan dari monitor kasir agar tidak merusak UI dashboard */
    }
</style>

<div class="max-w-6xl mx-auto px-4 py-4 space-y-6 text-slate-800">

    <div class="relative rounded-2xl p-6 bg-[#0B132B] border border-slate-800 overflow-hidden shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-cyan-400 flex items-center justify-center text-xl mt-1 shrink-0">
                <i class="fas fa-receipt"></i>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight">
                    Detail Invoice #{{ $transaction->invoice_number ?? 'INV-'.Str::padLeft($transaction->id, 5, '0') }}
                </h1>
                <p class="text-slate-400 text-sm mt-1">Pantau status pengerjaan dan rincian biaya BM Garage</p>
            </div>
        </div>
        
        <div class="flex flex-wrap items-center gap-3" id="action-buttons-wrapper">
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold px-5 py-3 rounded-xl text-sm transition">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            
            @if(strtolower($transaction->status) != 'completed')
                <button onclick="markAsCompleted({{ $transaction->id }})" id="btn-complete" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 py-3 rounded-xl text-sm transition shadow-sm">
                    <i class="fas fa-check-circle"></i> Selesai
                </button>
            @endif

            <button onclick="window.print()" id="btn-print" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-5 py-3 rounded-xl text-sm transition shadow-sm {{ strtolower($transaction->status) == 'completed' ? '' : 'hidden' }}">
                <i class="fas fa-print"></i> Cetak Struk
            </button>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-12 lg:col-span-7 bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
            <h2 class="text-lg font-bold mb-6 flex items-center gap-2 text-slate-800 border-b border-slate-100 pb-3">
                <i class="fas fa-id-card text-indigo-600"></i> Data Pelanggan & Kendaraan
            </h2>
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Nama Pelanggan</p>
                    <p class="font-bold text-lg text-slate-800 mt-0.5">{{ $transaction->nama_pelanggan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">No. Telepon</p>
                    <p class="font-semibold text-slate-700 mt-0.5">{{ $transaction->no_hp ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Model Motor</p>
                    <p class="font-semibold text-slate-700 mt-0.5">{{ $transaction->model_kendaraan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Plat Nomor</p>
                    <p class="font-black font-mono text-slate-800 bg-slate-50 border border-slate-200/60 rounded-lg px-2.5 py-1 inline-block mt-0.5 text-sm">{{ $transaction->plat_kendaraan ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-5 bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
            <h2 class="text-lg font-bold mb-6 text-slate-800 border-b border-slate-100 pb-3">Status & Waktu</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-slate-400 font-semibold text-sm">Waktu Masuk</span>
                    <span class="font-bold text-slate-700 text-sm">{{ \Carbon\Carbon::parse($transaction->created_at)->translatedFormat('d M Y - H:i') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-400 font-semibold text-sm">Status Nota</span>
                    <span id="badge-status" class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ strtolower($transaction->status) == 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $transaction->status ?? 'pending' }}
                    </span>
                </div>
                <div class="pt-4 border-t border-slate-100 text-right">
                    <span class="text-slate-400 font-bold text-xs uppercase tracking-wider">Total Tagihan</span>
                    <p class="text-3xl font-black text-indigo-600 mt-0.5">Rp {{ number_format($transaction->total ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm">
        <h2 class="text-lg font-bold mb-6 flex items-center gap-2 text-slate-800 border-b border-slate-100 pb-3">
            <i class="fas fa-list text-indigo-600"></i> Rincian Item Jasa & Sparepart
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                        <th class="text-center py-4 px-4 w-12">#</th>
                        <th class="text-left py-4 px-4">Nama Item / Deskripsi Pengerjaan</th>
                        <th class="text-center py-4 px-4 w-32">Kategori</th>
                        <th class="text-center py-4 px-4 w-20">Qty</th>
                        <th class="text-right py-4 px-4 w-40">Harga Satuan</th>
                        <th class="text-right py-4 px-4 w-44">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($transaction->details as $index => $detail)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-4 py-4 text-center text-slate-400 text-sm font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-4 font-bold text-slate-800 text-sm">{{ $detail->deskripsi ?? 'Jasa/Item Servis' }}</td>
                        <td class="px-4 py-4 text-center">
                            @if(empty($detail->spare_part_id))
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-amber-50 text-amber-700 border border-amber-200/60 uppercase tracking-wider">Jasa</span>
                            @else
                                <span class="px-2.5 py-1 text-[10px] font-black rounded-lg bg-cyan-50 text-cyan-700 border border-cyan-200/60 uppercase tracking-wider">Sparepart</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center font-bold text-slate-700 text-sm">{{ $detail->qty }}x</td>
                        <td class="px-4 py-4 text-right font-semibold text-slate-600 text-sm">Rp {{ number_format($detail->harga ?? 0, 0, ',', '.') }}</td>
                        <td class="px-4 py-4 text-right font-black text-slate-900 text-sm">Rp {{ number_format($detail->subtotal ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ==================== STRUK THERMAL (PRINT) ==================== -->
<div class="nota-thermal-wrapper">
    <div style="text-align: center; margin-bottom: 20px;">
        <h1 style="margin: 0; font-size: 22px; font-weight: bold;">BM GARAGE</h1>
        <p style="margin: 5px 0 3px 0; font-size: 12px; font-weight: bold;">Spesialis Servis & Perawatan Motor</p>
        <p style="margin: 0; font-size: 11px;">Kedung Malang, Jepara • Telp: 0857-8160-3684</p>
        <hr style="border: none; border-top: 1px solid #000; margin: 15px 0;">
        <h3 style="margin: 0; font-size: 14px; font-weight: bold;">STRUK SERVIS</h3>
    </div>

    <div style="font-size: 13px; line-height: 1.6; margin-bottom: 15px;">
        <table style="width: 100%;">
            <tr><td style="font-weight: bold; width: 18mm;">No. Struk</td><td>:</td><td>{{ $transaction->invoice_number ?? 'INV-'.Str::padLeft($transaction->id, 5, '0') }}</td></tr>
            <tr><td style="font-weight: bold;">Tanggal</td><td>:</td><td>{{ \Carbon\Carbon::parse($transaction->created_at)->translatedFormat('d M Y H:i') }}</td></tr>
            <tr><td style="font-weight: bold;">Pelanggan</td><td>:</td><td>{{ $transaction->nama_pelanggan }}</td></tr>
            <tr><td style="font-weight: bold;">Plat</td><td>:</td><td>{{ $transaction->plat_kendaraan }}</td></tr>
        </table>
    </div>

    <table style="width: 100%; font-size: 12px; border-collapse: collapse; margin-bottom: 15px;">
        <thead>
            <tr style="border-bottom: 1px solid #000;">
                <th style="text-align: left; padding-bottom: 8px; font-weight: bold; text-transform: uppercase;">Item</th>
                <th style="text-align: center; padding-bottom: 8px; font-weight: bold; width: 25mm; text-transform: uppercase;">Tipe</th>
                <th style="text-align: center; padding-bottom: 8px; font-weight: bold; width: 12mm; text-transform: uppercase;">Qty</th>
                <th style="text-align: right; padding-bottom: 8px; font-weight: bold; width: 30mm; text-transform: uppercase;">Harga Satuan</th>
                <th style="text-align: right; padding-bottom: 8px; font-weight: bold; width: 30mm; text-transform: uppercase;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->details as $detail)
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 10px 0; vertical-align: top;">
                    <div style="font-weight: bold;">{{ $detail->deskripsi ?? 'Jasa Servis / Item' }}</div>
                    @if(!empty($detail->catatan))
                        <div style="font-size: 11px; color: #666; font-style: italic; margin-top: 2px;">Catatan: {{ $detail->catatan }}</div>
                    @endif
                </td>
                <td style="text-align: center; padding: 10px 0; vertical-align: top;">
                    {{ empty($detail->spare_part_id) ? 'Jasa Utama' : 'Suku cadang' }}
                </td>
                <td style="text-align: center; padding: 10px 0; vertical-align: top;">{{ $detail->qty }}</td>
                <td style="text-align: right; padding: 10px 0; vertical-align: top;">Rp {{ number_format($detail->harga ?? 0, 0, ',', '.') }}</td>
                <td style="text-align: right; padding: 10px 0; vertical-align: top;">Rp {{ number_format($detail->subtotal ?? 0, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="border-top: 2px solid #000; padding-top: 8px; font-size: 14px; font-weight: bold;">
        <div style="display: flex; justify-content: space-between;">
            <span>TOTAL PEMBAYARAN</span>
            <span>Rp {{ number_format($transaction->total ?? 0, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- PERINGATAN GANTI OLI (Hanya muncul jika ada oli) --}}
    @php
        $hasOilChange = false;
        foreach($transaction->details as $detail) {
            if (stripos($detail->nama_item ?? '', 'oli') !== false || 
                stripos($detail->deskripsi ?? '', 'oli') !== false) {
                $hasOilChange = true;
                break;
            }
        }
    @endphp

    @if($hasOilChange)
    <div style="margin-top: 18px; padding: 10px; background: #fffbeb; border: 1px dashed #f59e0b; border-radius: 6px; font-size: 11px; line-height: 1.4;">
        <strong style="color: #b45309;">⚠️ Peringatan Ganti Oli</strong><br>
        Ganti oli mesin setiap <strong>2.000 km</strong> sekali<br>
        untuk menjaga performa motor tetap optimal.
    </div>
    @endif

    <div style="text-align: center; margin-top: 35px; font-size: 11px;">
        Terima Kasih<br>
        Servis Berkala = Motor Awet!
        <p>Selamat Berkendara dengan Aman bersama BM Garage!</p>
    </div>
</div>

<script>
function markAsCompleted(id) {

    fetch(`/transactions/${id}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            status: 'completed'
        })
    })
    .then(response => response.json())
    .then(data => {

        if (data.success) {

            // ubah badge status
            document.getElementById('badge-status').innerHTML = 'COMPLETED';
            document.getElementById('badge-status').className =
                'px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-100 text-emerald-700';

            // sembunyikan tombol selesai
            const btnComplete = document.getElementById('btn-complete');
            if (btnComplete) {
                btnComplete.remove();
            }

            // tampilkan tombol cetak
            document.getElementById('btn-print').classList.remove('hidden');

            // langsung buka print
            window.print();
        }

    })
    .catch(error => {
        console.error(error);
        alert('Gagal mengubah status transaksi.');
    });
}
</script>
@endsection