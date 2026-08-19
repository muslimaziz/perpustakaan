<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = ['user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_jatuh_tempo', 'tanggal_kembali', 'status'];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_kembali' => 'date',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function buku(): BelongsTo { return $this->belongsTo(Buku::class); }

    public function isTerlambat(): bool
    {
        return $this->status === 'dipinjam' && $this->tanggal_jatuh_tempo->isPast();
    }
}