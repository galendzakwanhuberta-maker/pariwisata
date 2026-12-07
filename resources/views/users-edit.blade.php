@extends('template')

@section('title', 'Edit User')

@section('content')
<h4>Edit User</h4>

@if ($errors->any())
    <ul class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-2">Nama <input type="text" name="name" value="{{ old('name', $user->name) }}"></div>
    <div class="mb-2">Email <input type="email" name="email" value="{{ old('email', $user->email) }}"></div>
    <div class="mb-2">Password Baru <input type="password" name="password" placeholder="Kosongkan jika tidak diganti"></div>
    <div class="mb-2">Konfirmasi Password <input type="password" name="password_confirmation"></div>
    <div class="mb-2">Level
        <select name="level">
            @foreach (['user', 'admin'] as $level)
                <option value="{{ $level }}" {{ old('level', $user->level) == $level ? 'selected' : '' }}>{{ $level }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="{{ route('users') }}">Kembali</a>
</form>
@endsection