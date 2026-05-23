<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Peminjaman;

class Anggota extends Model
{
    use HasFactory;
    protected $table = 'anggotas';
    protected $fillable = [
        'nis', 'nama_lengkap', 'kelas', 'jenis_kelamin',
        'alamat', 'no_telepon', 'email', 'tanggal_daftar', 'status_aktif'
    ];
    protected $casts = [
        'tanggal_daftar' => 'date',
        'status_aktif' => 'boolean'
    ];
 // Relasi ke Peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_anggota');
    }
 // Scope untuk anggota aktif
    public function scopeAktif($query)
    {
        return $query->where('status_aktif', true);
    }
 // Accessor untuk format tanggal daftar
    public function getTanggalDaftarFormattedAttribute()
    {
        return $this->tanggal_daftar->format('d/m/Y');
    }
}