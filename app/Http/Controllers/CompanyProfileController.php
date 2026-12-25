<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\About;
use App\Models\Activity; 
use App\Models\SparePart; 
use App\Models\Service;     // ← Tambahkan ini

class CompanyProfileController extends Controller
{
    public function index()
    {
        $about = About::firstOrCreate(['id' => 1], [
            'subtitle'     => 'FILOSOFI KERJA',
            'title'        => 'Tentang BM Garage',
            'description'  => 'BM Garage adalah bengkel motor premium...',
            'stat_count_1' => '98%',
            'stat_label_1' => 'KEPUASAN',
            'stat_count_2' => '24/7',
            'stat_label_2' => 'DUKUNGAN',
        ]);

        $activities = Activity::latest()->take(6)->get();
        
        // Hanya 4-5 item untuk halaman utama
        $spareParts = SparePart::latest()->take(5)->get(); 

        // Ambil semua layanan untuk section Layanan
        $services = Service::all();

        return view('public.company-profile', compact('about', 'activities', 'spareParts', 'services'));
    }

    /**
     * Halaman Semua Suku Cadang
     */
    public function allSpareParts()
    {
        $spareParts = SparePart::latest()->get();

        return view('public.all-spareparts', compact('spareParts'));
    }
}