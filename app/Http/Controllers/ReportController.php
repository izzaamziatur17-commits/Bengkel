<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\SparePart;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // PERBAIKAN 1: Tambahkan ?? 1 agar user tanpa workshop_id tetap bisa melihat data bengkel utama
        $workshopId = auth()->user()->workshop_id ?? 1;
        $period = $request->get('period', 'this-month');

        // 1. Tentukan rentang tanggal berdasarkan filter periode
        if ($period == 'last-month') {
            $startDate = Carbon::now()->subMonth()->startOfMonth();
            $endDate   = Carbon::now()->subMonth()->endOfMonth();
        } elseif ($period == 'this-year') {
            $startDate = Carbon::now()->startOfYear();
            $endDate   = Carbon::now()->endOfYear();
        } else {
            // Default: this-month
            $startDate = Carbon::now()->startOfMonth();
            $endDate   = Carbon::now()->endOfMonth();
        }

        // 2. Pendapatan (Hanya menghitung transaksi dengan status 'completed')
        $monthlyRevenue = Transaction::where('workshop_id', $workshopId)
            ->where('status', 'completed')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->sum('total');

        // 3. Total Transaksi (Semua status dalam periode tersebut untuk volume total)
        $totalTransactions = Transaction::where('workshop_id',$workshopId)
        ->whereBetween('tanggal',[
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        ])
        ->count();

        // 4. Transaksi Selesai / Berhasil (Ditambahkan klausa status 'completed')
        $completedTransactions = Transaction::where('workshop_id', $workshopId)
            ->where('status', 'completed')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->count();

        // 5. Grafik Data (Hanya mengambil data akumulasi dari transaksi 'completed')
        $revenueData = Transaction::where('workshop_id', $workshopId)
            ->where('status', 'completed')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->selectRaw('DATE(tanggal) as date, SUM(total) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 6. Sparepart Terlaris (Diambil dari transaksi yang sukses saja agar data sinkron)
        $topSpareparts = DB::table('transaction_details')
            ->join('spare_parts', 'transaction_details.spare_part_id', '=', 'spare_parts.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('spare_parts.workshop_id', $workshopId)
            ->where('transactions.status', 'completed')
            ->whereBetween('transactions.tanggal', [$startDate, $endDate])
            ->select('spare_parts.nama_part', DB::raw('SUM(transaction_details.qty) as total_qty'))
            ->groupBy('spare_parts.nama_part')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        // 7. Kirim data ke view
        return view('reports.index', compact(
            'period', 
            'monthlyRevenue', 
            'totalTransactions', 
            'completedTransactions', 
            'revenueData', 
            'topSpareparts'
        ));
    }

    public function exportPdf(Request $request)
    {
        $workshopId = auth()->user()->workshop_id ?? 1;
        $period = $request->get('period', 'this-month');

        // Filter dasar berdasarkan workshop dan hanya yang berstatus 'completed'
        $query = Transaction::where('workshop_id', $workshopId)
            ->where('status', 'completed');

        if ($period == 'this-month') {
            $query->whereBetween('tanggal', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
        } elseif ($period == 'last-month') {
            $query->whereBetween('tanggal', [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()]);
        } elseif ($period == 'this-year') {
            $query->whereBetween('tanggal', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()]);
        }

        $transactions = $query->with('details')->latest()->get();
        $totalRevenue = $transactions->sum('total');

        $pdf = \PDF::loadView('reports.pdf', compact('transactions', 'totalRevenue', 'period'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'Laporan_Bengkel_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }
}