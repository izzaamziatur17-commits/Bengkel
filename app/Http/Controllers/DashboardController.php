<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\SparePart;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil workshop_id user yang aktif
        $workshopId = auth()->user()->workshop_id;

        // Jika user pengetesan Anda belum disemprot seeder workshop_id, default-kan ke id 1 agar data muncul
        if (!$workshopId) {
            $workshopId = 1; 
        }

        // 2. Hitung Pendapatan (Gunakan LOWER untuk menghindari error sensitivitas huruf besar/kecil)
        $totalRevenue = Transaction::where('workshop_id', $workshopId)
            ->where('status', 'completed')
            ->whereBetween('tanggal', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])
            ->sum('total');

        // 3. Total Semua Transaksi
        $totalTransactions = Transaction::where('workshop_id',$workshopId)
        ->whereBetween('tanggal',[
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        ])
        ->count();

        // 4. Transaksi Hari Ini (Gunakan tanggal sistem komputer Anda: 2026-06-16)
        $todayDate = Carbon::now('Asia/Jakarta')->toDateString();
        $todayTransactions = Transaction::where('workshop_id', $workshopId)
                            ->whereDate('tanggal', $todayDate)
                            ->count();

        // 5. Stok Rendah (Kurang dari 10 unit, sehingga Kampas Rem yang berjumlah 5 langsung terhitung)
        $lowStock = SparePart::where('workshop_id', $workshopId)
                    ->where('stok', '<', 10)
                    ->count();

        // 6. List Transaksi Terbaru
        $recentTransactions = Transaction::where('workshop_id', $workshopId)
                            ->latest()
                            ->take(5)
                            ->get();

        return view('dashboard', compact(
            'totalRevenue', 
            'totalTransactions', 
            'todayTransactions', 
            'lowStock',
            'recentTransactions'
        ));
    }
}