@extends('layouts.app')

@section('content')
<h1>Dashboard</h1>
<div class="cards">
    <div class="card"><span>Judul buku</span><strong>{{ $totalBuku }}</strong></div>
    <div class="card"><span>Stok tersedia</span><strong>{{ $totalStok }}</strong></div>
    <div class="card"><span>Anggota</span><strong>{{ $totalAnggota }}</strong></div>
    <div class="card"><span>Sedang dipinjam</span><strong>{{ $dipinjam }}</strong></div>
    <div class="card warn"><span>Terlambat</span><strong>{{ $terlambat }}</strong></div>
</div>
@endsection