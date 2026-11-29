<?php

namespace App\Models;

use App\Enums\StatusBuku;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Buku extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'buku';

    protected $fillable = [
        'isbn',
        'judul',
        'penulis',
        'tahun',
        'jumlah_eksemplar',
        'status',
        'bahasa',
    ];

    protected $hidden = ['deleted_at'];

    protected $attributes = [
        'status' => 'tersedia',
    ];

    protected function casts(): array
    {
        return [
            'status' => StatusBuku::class,
        ];
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    public function scopeBerbahasa($query, string $bahasa)
    {
        return $query->where('bahasa', $bahasa);
    }
}
