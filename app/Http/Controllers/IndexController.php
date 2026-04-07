<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Reward;
use App\Models\Testimonial;
use App\Models\Trip;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(){

        $jadwals = Trip::select('id', 'nama_trip', 'tanggal_berangkat', 'tanggal_pulang', 'catatan', 'status_trip')
            ->latest('id')
            ->take(8)
            ->get();

        $rewards = Reward::select('id', 'nama_reward', 'deskripsi', 'poin_dibutuhkan', 'foto')
            ->where('stok', '>', 0)
            ->latest('id')
            ->take(8)
            ->get();

        $testimonials = Testimonial::select('id', 'nama', 'role', 'pesan', 'rating')
            ->where('is_active', true)
            ->latest('id')
            ->take(8)
            ->get();
        
        $faqs = Faq::where('is_active', true)
            ->orderBy('urutan')
            ->get();
        
        return view('index', compact('jadwals','rewards', 'testimonials', 'faqs'));
    }
}
