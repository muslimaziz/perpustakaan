<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate(['role' => 'required|in:admin,petugas,anggota']);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa mengubah role akun Anda sendiri.');
        }

        $user->update(['role' => $validated['role']]);
        return redirect()->route('users.index')->with('success', 'Role user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if ($user->peminjamans()->where('status', 'dipinjam')->exists()) {
            return redirect()->route('users.index')->with('error', 'User ini masih memiliki peminjaman buku yang belum dikembalikan.');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}