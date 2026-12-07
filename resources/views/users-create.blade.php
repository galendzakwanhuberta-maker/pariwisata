@extends('template')

@section('title', 'Tambah User')

@section('content')
<h4>Tambah User</h4>

@if ($errors->any())
    <ul class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('users.store') }}">
    @csrf
    <div class="mb-2">Nama <input type="text" name="name" value="{{ old('name') }}"></div>
    <div class="mb-2">Email <input type="email" name="email" value="{{ old('email') }}"></div>
    <div class="mb-2">Password <input type="password" name="password"></div>
    <div class="mb-2">Konfirmasi Password <input type="password" name="password_confirmation"></div>
    <div class="mb-2">Level
        <select name="level">
            @foreach (['user', 'admin'] as $level)
                <option value="{{ $level }}" {{ old('level') == $level ? 'selected' : '' }}>{{ $level }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('users') }}">Kembali</a>
</form>
@endsection