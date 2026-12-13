@extends('layouts.app')

@section('content')
<h1>Edit Anggota</h1>
<form action="{{ route('members.update', $member) }}" method="POST">
    @csrf
    @method('PUT')
    @include('members._form')
</form>
@endsection