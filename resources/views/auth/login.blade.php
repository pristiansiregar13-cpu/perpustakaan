@extends('layouts.app')

@section('content')
<h1>Login Petugas</h1>
<form action="{{ route('login') }}" method="POST">
    @csrf
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <label>Password</label>
    <input type="password" name="password">

    <button type="submit">Masuk</button>
</form>
@endsection