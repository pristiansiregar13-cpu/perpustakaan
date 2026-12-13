@extends('layouts.app')

@section('content')
<h1>Edit Buku</h1>
<form action="{{ route('books.update', $book) }}" method="POST">
    @csrf
    @method('PUT')
    @include('books._form')
</form>
@endsection