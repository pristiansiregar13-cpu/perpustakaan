@extends('layouts.app')

@section('content')
<h1>Daftar Anggota</h1>
<a href="{{ route('members.create') }}">+ Tambah Anggota</a>

<table>
    <tr>
        <th>No. Anggota</th>
        <th>Nama</th>
        <th>Telepon</th>
        <th>Aksi</th>
    </tr>
    @forelse ($members as $member)
    <tr>
        <td>{{ $member->no_anggota }}</td>
        <td>{{ $member->nama }}</td>
        <td>{{ $member->telepon }}</td>
        <td>
            <a href="{{ route('members.edit', $member) }}">Edit</a>
            <form action="{{ route('members.destroy', $member) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus anggota ini?')">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr><td colspan="4">Belum ada anggota.</td></tr>
    @endforelse
</table>
@endsection