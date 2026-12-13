@extends('layouts.app')

@section('content')
<h1>Catat Peminjaman</h1>
<form action="{{ route('loans.store') }}" method="POST">
    @csrf

    <label>Anggota</label>
    <select name="member_id">
        <option value="">-- Pilih anggota --</option>
        @foreach ($members as $m)
            <option value="{{ $m->id }}" @selected(old('member_id') == $m->id)>{{ $m->no_anggota }} - {{ $m->nama }}</option>
        @endforeach
    </select>
    @error('member_id') <div class="error">{{ $message }}</div> @enderror

    <label>Buku</label>
    <select name="book_id">
        <option value="">-- Pilih buku --</option>
        @foreach ($books as $b)
            <option value="{{ $b->id }}" @selected(old('book_id') == $b->id)>{{ $b->judul }} (stok {{ $b->stok }})</option>
        @endforeach
    </select>
    @error('book_id') <div class="error">{{ $message }}</div> @enderror

    <label>Tanggal Pinjam</label>
    <input type="date" name="tgl_pinjam" value="{{ old('tgl_pinjam', now()->toDateString()) }}">
    @error('tgl_pinjam') <div class="error">{{ $message }}</div> @enderror

    <label>Jatuh Tempo</label>
    <input type="date" name="tgl_jatuh_tempo" value="{{ old('tgl_jatuh_tempo', now()->addDays(7)->toDateString()) }}">
    @error('tgl_jatuh_tempo') <div class="error">{{ $message }}</div> @enderror

    <button type="submit">Simpan</button>
    <a href="{{ route('loans.index') }}">Batal</a>
</form>
@endsection