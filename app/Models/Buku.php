<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Peminjaman;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';
    protected $primaryKey = 'id';

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'jumlah_halaman',
        'kategori',
        'stok',
        'sinopsis',
        'sampul'
    ];

    // Relasi ke Peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_buku');
    }

    // Scope untuk buku yang tersedia (stok > 0)
    public function scopeTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }

    // Scope untuk buku berdasarkan kategori
    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    // Scope untuk pencarian buku
    public function scopeCari($query, $keyword)
    {
        return $query->where('judul', 'LIKE', "%{$keyword}%")
                     ->orWhere('penulis', 'LIKE', "%{$keyword}%");
    }

    // Accessor untuk menampilkan status stok
    public function getStatusStokAttribute()
    {
        if ($this->stok > 0) {
            return '<span class="badge bg-success">Tersedia</span>';
        }

        return '<span class="badge bg-danger">Habis</span>';
    }
}