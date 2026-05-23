<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Buku;
use App\Models\Anggota;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamen';

    protected $fillable = [
        'id_buku',
        'id_anggota',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'status',
        'denda'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_kembali' => 'date',
        'denda' => 'decimal:2'
    ];

    // Relasi ke Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku');
    }

    // Relasi ke Anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }

    // Scope untuk peminjaman aktif
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['dipinjam', 'terlambat']);
    }

    // Scope untuk peminjaman terlambat
    public function scopeTerlambat($query)
    {
        return $query->where('status', 'terlambat');
    }

    // Hitung denda otomatis
    public function hitungDenda()
    {
        if ($this->tanggal_kembali && $this->tanggal_kembali > $this->tanggal_jatuh_tempo) {
            $hariTerlambat = $this->tanggal_kembali->diffInDays($this->tanggal_jatuh_tempo);
            return $hariTerlambat * 1000; // Rp. 1000 per hari
        }

        return 0;
    }
}