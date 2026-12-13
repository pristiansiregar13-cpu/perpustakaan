@extends('layouts.app')

@section('content')
<h1>Tambah Anggota</h1>
<form action="{{ route('members.store') }}" method="POST">
    @csrf
    @include('members._form')
</form>
@endsection