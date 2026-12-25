<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\SparePart;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function index()
    {
        $workshopId = auth()->user()->workshop_id ?? 1;

        $transactions = Transaction::where('workshop_id', $workshopId)
                        ->with('details')
                        ->latest()
                        ->get();

        $totalInvoice = Transaction::where('workshop_id', $workshopId)->count();

        $cancelCount = Transaction::where('workshop_id', $workshopId)
                            ->where('status','cancel')
                            ->count();

        $pendingCount = Transaction::where('workshop_id', $workshopId)
                            ->where('status','pending')
                            ->count();

        $completedCount = Transaction::where('workshop_id', $workshopId)
                            ->where('status','completed')
                            ->count();

        return view('transactions.index', compact(
            'transactions',
            'totalInvoice',
            'cancelCount',
            'pendingCount',
            'completedCount'
        ));
    }

    public function create()
    {
        $workshopId = auth()->user()->workshop_id ?? 1;

        $spareParts = SparePart::where('workshop_id', $workshopId)
                    ->where('stok', '>', 0)
                    ->get();

        return view('transactions.create', compact('spareParts'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Data Utama
        $request->validate([
            'nama_pelanggan'  => 'required|string|max:255',
            'no_hp'           => 'nullable|string|max:20',
            'plat_kendaraan'  => 'required|string|max:20',
            'model_kendaraan' => 'nullable|string|max:255',
            'items'           => 'required|array|min:1',
        ]);

        $workshopId = auth()->user()->workshop_id ?? 1;

        // 2. Buat Data Transaksi Utama
        $transaction = Transaction::create([
            'invoice_number'  => 'INV-' . date('YmdHis'),
            'workshop_id'     => $workshopId,
            'nama_pelanggan'  => $request->nama_pelanggan,
            'no_hp'           => $request->no_hp,
            'plat_kendaraan'  => $request->plat_kendaraan,
            'model_kendaraan' => $request->model_kendaraan,
            'tanggal'         => now()->toDateString(),
            'status'          => 'pending',
            'total'           => 0, 
        ]);

        $grandTotal = 0;

        // 3. Loop & Simpan Rincian Item
        foreach ($request->items as $item) {
            $qty = intval($item['qty'] ?? 1);
            $hargaSatuan = floatval($item['harga'] ?? 0);
            $subtotal = $qty * $hargaSatuan;

            if ($qty > 0 && $hargaSatuan > 0) {
                
                if (!empty($item['spare_part_id'])) {
                    // Sparepart
                    $sparePart = SparePart::find($item['spare_part_id']);
                    $sparePartId = $item['spare_part_id'];
                    $catatanTambahan = !empty($item['deskripsi']) ? ' (' . $item['deskripsi'] . ')' : '';
                    $deskripsiFix = ($sparePart ? $sparePart->nama_part : 'Sparepart') . $catatanTambahan;

                    if ($sparePart) {
                        $sparePart->decrement('stok', $qty);
                    }
                } else {
                    // Jasa / Custom
                    $sparePartId = null;
                    $deskripsiFix = $item['nama_item'] ?? ($item['deskripsi'] ?? 'Jasa Servis');
                }

                $transaction->details()->create([
                    'spare_part_id' => $sparePartId,
                    'deskripsi'     => $deskripsiFix,
                    'qty'           => $qty,
                    'harga'         => $hargaSatuan, 
                    'subtotal'      => $subtotal,
                ]);

                $grandTotal += $subtotal;
            }
        }

        // 4. Update total akhir
        $transaction->update(['total' => $grandTotal]);

        return redirect()->route('transactions.index')->with('success', '✅ Transaksi berhasil dibuat!');
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load('details');
        return view('transactions.edit', compact('transaction'));
    }

    // ==================== PERBAIKAN DISINI ====================
    public function updateStatus(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,completed',
        ]);

        $transaction->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'status' => $transaction->status
        ]);
    }

    // ==================== FUNGSI HAPUS TRANSAKSI ====================
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        // 1. Kembalikan stok sparepart ke database (karena transaksi dibatalkan/dihapus)
        foreach ($transaction->details as $detail) {
            if ($detail->spare_part_id) {
                $sparePart = SparePart::find($detail->spare_part_id);
                if ($sparePart) {
                    $sparePart->increment('stok', $detail->qty);
                }
            }
        }

        // 2. Hapus data rincian item/detail transaksi
        $transaction->details()->delete();

        // 3. Hapus data transaksi utama
        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', '✅ Data invoice berhasil dihapus dan stok dikembalikan!');
    }
}