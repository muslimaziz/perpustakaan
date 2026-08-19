@extends('layouts.app')
@section('title', 'Kelola User')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-title">Kelola User</div>
            <p class="page-subtitle">Atur role setiap user terdaftar</p>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif

    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Ubah Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td style="font-weight: 600;">
                                {{ $user->name }}
                                @if ($user->id === auth()->id())<span class="badge-pill badge-dipinjam">Anda</span>@endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge-pill badge-dikembalikan">{{ ucfirst($user->role) }}</span></td>
                            <td>
                                <form action="{{ route('users.updateRole', $user->id) }}" method="POST" style="display: flex; gap: 6px;">
                                    @csrf @method('PUT')
                                    <select name="role" class="form-control" style="width: auto; padding: 6px 10px; font-size: 13px;">
                                        <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
                                        <option value="anggota" {{ $user->role == 'anggota' ? 'selected' : '' }}>Anggota</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                                </form>
                            </td>
                            <td>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px;">{{ $users->links() }}</div>
@endsection