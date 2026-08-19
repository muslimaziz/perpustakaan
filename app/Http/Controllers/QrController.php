<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class QrController extends Controller
{
    public function image(Buku $buku)
    {
        $url = route('buku.scan', $buku->id);
        $qrCode = new QrCode($url);
        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        return response($result->getString(), 200)->header('Content-Type', $result->getMimeType());
    }

    public function scan(Buku $buku)
    {
        $user = auth()->user();

        $peminjamanSaya = Peminjaman::where('buku_id', $buku->id)
            ->where('user_id', $user->id)->where('status', 'dipinjam')->first();

        $peminjamanAktif = null;

        if ($user->isAdmin() || $user->role === 'petugas') {
            $peminjamanAktif = Peminjaman::with('user')
                ->where('buku_id', $buku->id)->where('status', 'dipinjam')->get();
        }

        return view('buku.scan', compact('buku', 'peminjamanSaya', 'peminjamanAktif'));
    }
}