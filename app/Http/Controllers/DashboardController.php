<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalStok = Buku::sum('stok');
        $totalKategori = Category::count();

        return view('dashboard', compact('totalBuku', 'totalStok', 'totalKategori'));
    }
}