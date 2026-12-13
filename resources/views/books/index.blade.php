@extends('layouts.app')

@section('content')
<h1>Daftar Buku</h1>
<a href="{{ route('books.create') }}">+ Tambah Buku</a>
<form method="GET" action="{{ route('books.index') }}" style="margin-top:1rem">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau penulis" style="width:70%">
    <button type="submit">Cari</button>
</form>

<table>
    <tr>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    @forelse ($books as $book)
    <tr>
        <td>{{ $book->judul }}</td>
        <td>{{ $book->penulis }}</td>
        <td>{{ $book->penerbit }}</td>
        <td>{{ $book->tahun }}</td>
        <td>{{ $book->stok }}</td>
        <td>
            <a href="{{ route('books.edit', $book) }}">Edit</a>
            <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus buku ini?')">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="6">Belum ada buku.</td></tr>
    @endforelse
</table>
@endsection