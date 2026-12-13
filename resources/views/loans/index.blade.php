@extends('layouts.app')

@section('content')
<h1>Daftar Peminjaman</h1>
<a href="{{ route('loans.create') }}">+ Catat Peminjaman</a>

<table>
    <tr>
        <th>Anggota</th>
        <th>Buku</th>
        <th>Pinjam</th>
        <th>Jatuh Tempo</th>
        <th>Kembali</th>
        <th>Status</th>
        <th>Denda</th>
        <th>Aksi</th>
    </tr>
    @forelse ($loans as $loan)
    <tr>
        <td>{{ $loan->member->nama }}</td>
        <td>{{ $loan->book->judul }}</td>
        <td>{{ $loan->tgl_pinjam->format('d/m/Y') }}</td>
        <td>{{ $loan->tgl_jatuh_tempo->format('d/m/Y') }}</td>
        <td>{{ $loan->tgl_kembali?->format('d/m/Y') ?? '-' }}</td>
        <td>{{ $loan->status }}</td>
        <td>Rp{{ number_format($loan->denda, 0, ',', '.') }}</td>
        <td>
            @if ($loan->status === 'dipinjam')
            <form action="{{ route('loans.return', $loan) }}" method="POST" style="display:inline">
                @csrf
                @method('PATCH')
                <button type="submit">Kembalikan</button>
            </form>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="8">Belum ada peminjaman.</td></tr>
    @endforelse
</table>
@endsection