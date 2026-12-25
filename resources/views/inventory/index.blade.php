@extends('layouts.app')

@section('page_title', 'Stok Suku Cadang - BM Garage')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6 space-y-6 animate-fade-in text-slate-800">
    
    {{-- HEADER WORKSHOP BLOCK --}}
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 shadow-md border border-slate-800 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 text-indigo-400 font-bold uppercase tracking-wider text-xs mb-1">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                Sistem Inventori Bengkel
            </div>
            <h1 class="text-2xl md:text-3xl font-black text-white tracking-tight flex items-center gap-2">
                <i class="fas fa-boxes text-cyan-400"></i> Manajemen Suku Cadang
            </h1>
            <p class="text-slate-400 text-sm mt-1 font-medium">Pantau ketersediaan, perbarui log kuantitas, dan kelola katalog part BM Garage Anda.</p>
        </div>
        <div class="flex-shrink-0">
            <a href="{{ route('inventory.create') }}" 
               class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-cyan-500 to-indigo-600 hover:from-cyan-400 hover:to-indigo-500 text-white font-extrabold px-5 py-3 rounded-2xl shadow-lg text-sm tracking-wide transition duration-200 border-b-4 border-indigo-800 active:border-b-0 w-full sm:w-auto">
                <i class="fas fa-plus-circle"></i> Tambah Part Baru
            </a>
        </div>
    </div>

    {{-- ALERT: LOW STOCK WITH GLASSMORPHISM STYLE --}}
    @if($lowStock->count() > 0)
    <div class="bg-amber-50/60 backdrop-blur-sm border border-amber-300 p-5 rounded-3xl shadow-sm">
        <div class="flex items-center gap-2.5 mb-4 border-b border-amber-200 pb-2.5">
            <i class="fas fa-exclamation-triangle text-amber-600 text-base"></i>
            <h3 class="font-black text-amber-900 tracking-tight text-sm uppercase">Perhatian: Ketersediaan Unit Menipis (Stok < 10)</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($lowStock as $item)
            <div class="bg-white/90 p-3.5 rounded-2xl border border-amber-200 shadow-xs flex items-center justify-between gap-3 group transition hover:border-amber-400">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center overflow-hidden flex-shrink-0 p-1 shadow-inner">
                        @if($item->icon && file_exists(public_path('storage/' . $item->icon)))
                            <img src="{{ asset('storage/' . $item->icon) }}" alt="" class="max-h-full max-w-full object-contain transition duration-200 group-hover:scale-105">
                        @else
                            <i class="fas fa-cubes text-amber-400 text-lg"></i>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 truncate text-sm tracking-tight">{{ $item->nama_part }}</p>
                        <p class="text-[11px] font-mono font-bold text-slate-400 mt-0.5 uppercase tracking-wider">SKU: {{ $item->sku }}</p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    <span class="inline-flex bg-amber-100 text-amber-800 px-2.5 py-1 rounded-xl font-black text-xs border border-amber-200">
                        {{ $item->stok }} <span class="text-[10px] font-bold ml-0.5 uppercase">Pcs</span>
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- MAIN DATA TABLE CARD --}}
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="text-slate-500 text-xs font-bold uppercase tracking-wider bg-slate-50 border-b border-slate-200/80">
                        <th class="px-5 py-4 text-left">Info Detail Barang</th>
                        <th class="px-5 py-4 text-left w-36">Kode SKU</th>
                        <th class="px-5 py-4 text-left w-40">Kategori</th>
                        <th class="px-5 py-4 text-center w-32">Sisa Stok</th>
                        <th class="px-5 py-4 text-right w-44">Harga Jual</th>
                        <th class="px-5 py-4 text-center w-40">Aksi Kontrol</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-sm font-semibold">
                    @foreach($parts as $part)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-slate-50 border border-slate-200/80 rounded-xl flex items-center justify-center overflow-hidden p-1.5 flex-shrink-0 shadow-inner group">
                                    @if($part->icon && file_exists(public_path('storage/' . $part->icon)))
                                        <img src="{{ asset('storage/' . $part->icon) }}" alt="{{ $part->nama_part }}" class="max-h-full max-w-full object-contain transition duration-200 group-hover:scale-105">
                                    @else
                                        <i class="fas fa-image text-slate-300 text-base"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-900 block text-base tracking-tight truncate">{{ $part->nama_part }}</span>
                                    <span class="text-xs text-slate-400 line-clamp-1 font-medium mt-0.5">{{ $part->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}</span>
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-5 py-3.5 font-mono text-xs text-slate-500 font-bold tracking-wide">
                            {{ $part->sku }}
                        </td>
                        
                        <td class="px-5 py-3.5">
                            <span class="inline-flex bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-lg text-xs font-bold border border-indigo-100 uppercase tracking-wide">
                                {{ $part->kategori }}
                            </span>
                        </td>
                        
                        <td class="px-5 py-3.5 text-center">
                            @if($part->stok < 10)
                                <span class="inline-flex bg-rose-50 text-rose-700 px-2.5 py-1 rounded-xl font-black text-xs border border-rose-100 shadow-2xs uppercase tracking-wide">
                                    {{ $part->stok }} <span class="text-[10px] font-bold ml-0.5">Pcs</span>
                                </span>
                            @else
                                <span class="inline-flex text-slate-800 font-bold text-sm bg-slate-50 border border-slate-200/60 px-2.5 py-1 rounded-xl shadow-inner">
                                    {{ $part->stok }} <span class="text-slate-400 font-medium text-xs ml-0.5">Pcs</span>
                                </span>
                            @endif
                        </td>
                        
                        <td class="px-5 py-3.5 text-right font-black text-slate-900 font-mono text-sm">
                            Rp {{ number_format($part->harga_jual, 0, ',', '.') }}
                        </td>
                        
                        <td class="px-5 py-3.5 text-center">
                            <div class="flex justify-center items-center gap-2">
                                {{-- Quick Add Stock --}}
                                <button onclick="stockIn({{ $part->id }}, '{{ addslashes($part->nama_part) }}')" 
                                        class="w-8 h-8 inline-flex items-center justify-center text-emerald-600 hover:text-white hover:bg-emerald-600 bg-white border border-slate-200 rounded-lg shadow-2xs transition duration-150" 
                                        title="Tambah Stok">
                                    <i class="fas fa-plus text-xs"></i>
                                </button>
                                
                                {{-- Edit Button --}}
                                <a href="{{ route('inventory.edit', $part->id) }}" 
                                   class="w-8 h-8 inline-flex items-center justify-center text-cyan-600 hover:text-white hover:bg-cyan-600 bg-white border border-slate-200 rounded-lg shadow-2xs transition duration-150" 
                                   title="Ubah Data">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>
                                
                                {{-- Delete Button --}}
                                <button onclick="deletePart({{ $part->id }}, '{{ addslashes($part->nama_part) }}')" 
                                        class="w-8 h-8 inline-flex items-center justify-center text-rose-600 hover:text-white hover:bg-rose-600 bg-white border border-slate-200 rounded-lg shadow-2xs transition duration-150" 
                                        title="Hapus Data">
                                    <i class="fas fa-trash-alt text-xs"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function stockIn(id, name) {
    let qty = prompt(`Masukkan penambahan jumlah kuantitas stok masuk untuk item "${name}":`, "10");
    if (qty && qty > 0) {
        fetch('/inventory/stock-in', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ spare_part_id: id, qty: parseInt(qty) })
        })
        .then(response => {
            if (response.ok) {
                alert('✅ Pembaruan log inventori stok berhasil disimpan!');
                location.reload();
            } else {
                alert('❌ Gagal mengubah nilai kuantitas. Silakan cek kembali inputan Anda.');
            }
        })
        .catch(() => alert('❌ Gagal memproses, gangguan transmisi server internal.'));
    }
}

function deletePart(id, name) {
    if (confirm(`Apakah Anda sepenuhnya yakin ingin menghapus data "${name}" dari sistem inventori gudang?`)) {
        fetch(`/inventory/${id}`, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ _method: 'DELETE' })
        })
        .then(response => {
            if (response.ok || response.status === 200) {
                alert('✅ Data suku cadang berhasil dihapus secara permanen!');
                location.reload();
            } else {
                alert('❌ Gagal menghapus data. Item kemungkinan masih terikat dengan transaksi.');
            }
        })
        .catch(() => alert('❌ Gangguan koneksi sistem database saat menghapus berkas.'));
    }
}
</script>
@endsection