@extends('layouts.app')

@section('page_title', 'Transaksi Baru - BM Garage')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-4 space-y-6 text-slate-700 animate-fade-in">
    
    {{-- Header Section --}}
    <div class="relative rounded-2xl p-6 bg-[#0B132B] border border-slate-800 overflow-hidden shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-cyan-400 flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-indigo-400 uppercase tracking-widest mb-1">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span> Realtime Analytics
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight flex items-center gap-2">
                    Transaksi Baru
                </h1>
                <p class="text-slate-400 text-sm mt-1">Isi detail identitas pelanggan, unit motor, serta rincian sparepart atau tindakan mekanik untuk BM Garage.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3 w-full md:w-auto justify-between md:justify-end shrink-0">
            <div class="border border-slate-800 bg-[#111A35] px-4 py-2 rounded-xl text-right hidden sm:block">
                <span class="block text-xs font-bold text-cyan-400 uppercase tracking-wider">Status Sistem</span>
                <span class="text-xs font-bold text-white flex items-center gap-1.5 mt-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Semua Mesin Normal
                </span>
            </div>
            <a href="{{ route('transactions.index') }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-300 font-bold px-5 py-3 rounded-xl shadow-sm text-sm uppercase tracking-wider transition">
                <i class="fas fa-arrow-left text-cyan-400"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Notifications --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center text-xs shadow-sm">
                <i class="fas fa-check"></i>
            </div>
            <p class="text-sm font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg bg-rose-500 text-white flex items-center justify-center text-xs shadow-sm">
                <i class="fas fa-exclamation"></i>
            </div>
            <p class="text-sm font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('transactions.store') }}" id="transactionForm" class="space-y-6">
        @csrf

        {{-- Customer & Vehicle Data --}}
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
            <h2 class="text-base font-black text-slate-800 tracking-tight flex items-center gap-2 mb-6 border-b border-slate-100 pb-4 uppercase">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm shadow-inner"><i class="fas fa-user"></i></div>
                Data Pelanggan & Kendaraan
            </h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-extrabold mb-2">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-800 text-sm font-semibold placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition" placeholder="Nama Lengkap" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-extrabold mb-2">Nomor HP</label>
                    <input type="text" name="no_hp" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-800 text-sm font-semibold placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition" placeholder="08123456xxx">
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-extrabold mb-2">No. Plat Kendaraan</label>
                    <input type="text" name="plat_kendaraan" class="w-full bg-slate-950 text-white font-mono uppercase tracking-wider border border-slate-800 rounded-xl px-4 py-2.5 text-sm font-bold placeholder-slate-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-slate-700 transition" placeholder="B 1234 XYZ" required>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wider text-slate-400 font-extrabold mb-2">Model Kendaraan</label>
                    <input type="text" name="model_kendaraan" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-800 text-sm font-semibold placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition" placeholder="Contoh: Honda Beat, NMAX">
                </div>
            </div>
        </div>

        {{-- Dynamic Items List Section --}}
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 border-b border-slate-100 pb-4 mb-6">
                <h2 class="text-base font-black text-slate-800 tracking-tight flex items-center gap-2 uppercase">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm shadow-inner"><i class="fas fa-tools"></i></div>
                    Daftar Jasa & Suku Cadang
                </h2>
                <button type="button" onclick="addItem()" class="inline-flex items-center justify-center gap-2 bg-[#0B132B] hover:bg-indigo-950 text-white font-bold px-5 py-2.5 rounded-xl shadow-sm text-xs uppercase tracking-wider transition w-full sm:w-auto">
                    <i class="fas fa-plus text-cyan-400"></i> Tambah Item Baris
                </button>
            </div>
            
            <div id="itemsContainer" class="space-y-4"></div>
        </div>

        {{-- Total & Submit Actions --}}
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-2xs flex flex-col sm:flex-row justify-between items-center gap-6">
            <div class="text-center sm:text-left">
                <p class="text-xs uppercase tracking-wider text-slate-400 font-extrabold mb-1">Total Estimasi Pembayaran</p>
                <p id="grandTotal" class="text-3xl md:text-4xl font-black text-indigo-600 tracking-tight">Rp 0</p>
            </div>
            <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-8 py-4 rounded-xl text-sm uppercase tracking-wider shadow-sm transition">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>

<script>
let itemCount = 0;

function addItem() {
    itemCount++;
    const container = document.getElementById('itemsContainer');
    
    const html = `
        <div class="group border border-slate-100 bg-slate-50/40 hover:bg-white hover:border-slate-200 rounded-2xl p-5 transition-all shadow-2xs" id="item-${itemCount}">
            <div class="grid grid-cols-12 gap-4 items-center">
                
                <div class="col-span-12 lg:col-span-2">
                    <label class="block text-xs uppercase text-slate-400 font-extrabold mb-1.5">Jenis Item</label>
                    <select onchange="toggleItemType(this, ${itemCount})" class="w-full border border-slate-200 bg-white rounded-xl px-3 py-2.5 text-sm font-bold text-slate-700 focus:outline-none focus:border-indigo-500 transition cursor-pointer">
                        <option value="sparepart">⚙️ Sparepart</option>
                        <option value="jasa">🛠️ Jasa / Custom</option>
                    </select>
                </div>

                <div class="col-span-12 lg:col-span-4" id="wrapper-input-${itemCount}">
                    <label class="block text-xs uppercase text-slate-400 font-extrabold mb-1.5">Pilih Suku Cadang</label>
                    <div class="relative select-container">
                        <select name="items[${itemCount}][spare_part_id]" 
                                class="w-full border border-slate-200 bg-white rounded-xl pl-3 pr-9 py-2.5 text-sm font-bold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 transition appearance-none cursor-pointer" 
                                onchange="updatePrice(this)" required>
                            <option value="">-- Pilih Suku Cadang --</option>
                            @foreach($spareParts as $part)
                            <option value="{{ $part->id }}" data-price="{{ $part->harga_jual }}">
                                {{ $part->nama_part }} (Rp {{ number_format($part->harga_jual, 0, ',', '.') }})
                            </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-[10px] opacity-50 text-slate-500">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div class="col-span-12 lg:col-span-2">
                    <label class="block text-xs uppercase text-slate-400 font-extrabold mb-1.5">Catatan / Deskripsi</label>
                    <input type="text" name="items[${itemCount}][deskripsi]" 
                           placeholder="Ex: Bagian depan, kiri, dll" 
                           class="w-full border border-slate-200 bg-white rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 transition">
                </div>

                <div class="col-span-4 lg:col-span-1">
                    <label class="block text-xs uppercase text-slate-400 font-extrabold mb-1.5 text-center">Qty</label>
                    <input type="number" name="items[${itemCount}][qty]" 
                           value="1" min="1" 
                           class="w-full border border-slate-200 bg-white rounded-xl px-2 py-2.5 text-sm font-black text-center text-slate-800 focus:outline-none focus:border-indigo-500 transition" 
                           oninput="calculateTotal()">
                </div>

                <div class="col-span-6 lg:col-span-2">
                    <label class="block text-xs uppercase text-slate-400 font-extrabold mb-1.5 text-right">Harga Satuan</label>
                    <input type="number" name="items[${itemCount}][harga]" 
                           placeholder="0" 
                           class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2.5 text-sm font-black text-right text-slate-800 focus:outline-none focus:border-indigo-500 transition" 
                           readonly oninput="calculateTotal()" required>
                </div>

                <div class="col-span-2 lg:col-span-1 text-center mt-5 lg:mt-0">
                    <button type="button" onclick="removeItem(${itemCount})" 
                            class="text-slate-400 hover:text-red-500 p-2 text-sm transition inline-flex items-center justify-center bg-slate-100 hover:bg-red-50 rounded-xl h-10 w-10 border border-transparent hover:border-red-100">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>`;
    
    container.insertAdjacentHTML('beforeend', html);
    calculateTotal();
}

// Fungsi untuk mengganti input field saat jenis item diubah
function toggleItemType(selectElement, id) {
    const wrapper = document.getElementById(`wrapper-input-${id}`);
    const row = selectElement.closest(`div[id="item-${id}"]`);
    const priceInput = row.querySelector('input[name*="harga"]');
    
    if (selectElement.value === 'jasa') {
        wrapper.innerHTML = `
            <label class="block text-xs uppercase text-slate-400 font-extrabold mb-1.5">Nama Jasa / Tindakan</label>
            <input type="hidden" name="items[${id}][spare_part_id]" value="">
            <input type="text" name="items[${id}][nama_item]" 
                   placeholder="Contoh: Jasa Tambal Ban, Servis CVT" 
                   class="w-full border border-slate-200 bg-white rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 focus:outline-none focus:border-indigo-500 transition" required>
        `;
        priceInput.removeAttribute('readonly');
        priceInput.classList.remove('bg-slate-50');
        priceInput.value = '';
    } else {
        wrapper.innerHTML = `
            <label class="block text-xs uppercase text-slate-400 font-extrabold mb-1.5">Pilih Suku Cadang</label>
            <div class="relative select-container">
                <select name="items[${id}][spare_part_id]" 
                        class="w-full border border-slate-200 bg-white rounded-xl pl-3 pr-9 py-2.5 text-sm font-bold text-slate-700 focus:outline-none focus:border-indigo-500 transition appearance-none cursor-pointer" 
                        onchange="updatePrice(this)" required>
                    <option value="">-- Pilih Suku Cadang --</option>
                    @foreach($spareParts as $part)
                    <option value="{{ $part->id }}" data-price="{{ $part->harga_jual }}">
                        {{ $part->nama_part }} (Rp {{ number_format($part->harga_jual, 0, ',', '.') }})
                    </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-[10px] opacity-50 text-slate-500">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        `;
        priceInput.setAttribute('readonly', true);
        priceInput.classList.add('bg-slate-50');
        priceInput.value = '';
    }
    calculateTotal();
}

function updatePrice(select) {
    const row = select.closest('div[id^="item-"]');
    const priceInput = row.querySelector('input[name*="harga"]');
    
    if (!select.value) {
        priceInput.value = '';
        calculateTotal();
        return;
    }
    
    const price = select.options[select.selectedIndex].dataset.price;
    if (row && price) {
        priceInput.value = price;
        calculateTotal();
    }
}

function removeItem(id) {
    const totalRows = document.querySelectorAll('#itemsContainer > div').length;
    if (totalRows > 1) {
        document.getElementById(`item-${id}`).remove();
        calculateTotal();
    } else {
        alert('Minimal harus ada 1 item pengerjaan di dalam nota transaksi!');
    }
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('#itemsContainer > div').forEach(item => {
        const qty = parseFloat(item.querySelector('input[name*="qty"]').value) || 0;
        const harga = parseFloat(item.querySelector('input[name*="harga"]').value) || 0;
        total += qty * harga;
    });
    document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

window.onload = () => addItem();
</script>
@endsection