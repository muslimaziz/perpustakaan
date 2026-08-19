<?php
namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $query = Peminjaman::with(['buku', 'user'])->latest();

        if (auth()->user()->role === 'anggota') {
            $query->where('user_id', auth()->id());
        }

        $peminjamans = $query->paginate(10);
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['buku_id' => 'required|exists:bukus,id']);
        $buku = Buku::findOrFail($validated['buku_id']);

        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku habis, tidak bisa dipinjam.');
        }

        $sedangDipinjam = Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $buku->id)->where('status', 'dipinjam')->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Anda masih meminjam buku ini, kembalikan dulu sebelum pinjam lagi.');
        }

        $totalDipinjam = Peminjaman::where('user_id', auth()->id())->where('status', 'dipinjam')->count();

        if ($totalDipinjam >= 3) {
            return back()->with('error', 'Anda sudah mencapai batas maksimal 3 buku dipinjam sekaligus.');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect()->route('peminjaman.index')
            ->with('success', 'Buku berhasil dipinjam. Batas pengembalian: ' . now()->addDays(7)->format('d-m-Y'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        abort_unless(auth()->user()->isAdmin() || auth()->user()->role === 'petugas', 403);

        if ($peminjaman->status === 'dikembalikan') {
            return back()->with('error', 'Buku ini sudah ditandai dikembalikan sebelumnya.');
        }

        $peminjaman->update(['status' => 'dikembalikan', 'tanggal_kembali' => now()]);
        $peminjaman->buku()->increment('stok');

        return redirect()->route('peminjaman.index')->with('success', 'Buku berhasil ditandai dikembalikan.');
    }
}