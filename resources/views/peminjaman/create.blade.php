@extends('layouts.app')

@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Peminjaman Buku')

@section('content')

<div class="card">
<div class="card-body">

<form action="{{ route('peminjaman.store') }}" method="POST">
@csrf

<div class="mb-3">
<label class="form-label">Pilih Buku</label>
<select name="id_buku" class="form-control" required>

<option value="">-- Pilih Buku --</option>

@foreach($buku as $item)

<option value="{{ $item->id }}">
{{ $item->judul }}
</option>

@endforeach

</select>
</div>


<div class="mb-3">
<label class="form-label">Pilih Anggota</label>
<select name="id_anggota" class="form-control" required>

<option value="">-- Pilih Anggota --</option>

@foreach($anggota as $item)

<option value="{{ $item->id }}">
{{ $item->nama }}
</option>

@endforeach

</select>
</div>


<div class="mb-3">
<label class="form-label">Tanggal Pinjam</label>
<input type="date" name="tanggal_pinjam" class="form-control" required>
</div>


<div class="mb-3">
<label class="form-label">Tanggal Jatuh Tempo</label>
<input type="date" name="tanggal_jatuh_tempo" class="form-control" required>
</div>


<button class="btn btn-primary">
Simpan
</button>

<a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

@endsection