<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'category_id', 'stok'];

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }

    public function peminjamans(): HasMany { return $this->hasMany(Peminjaman::class); }
}