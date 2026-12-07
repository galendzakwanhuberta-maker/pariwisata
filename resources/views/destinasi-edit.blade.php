@extends('template')

@section('title', 'Edit Destinasi')

@section('content')
<h4>Edit Destinasi Wisata</h4>

@if ($errors->any())
    <ul class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('destinasi.update', $destinasi->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-2">Nama Destinasi <input type="text" name="nama_destinasi" value="{{ old('nama_destinasi', $destinasi->nama_destinasi) }}"></div>
    <div class="mb-2">Lokasi <input type="text" name="lokasi" value="{{ old('lokasi', $destinasi->lokasi) }}"></div>
    <div class="mb-2">Deskripsi <textarea name="deskripsi">{{ old('deskripsi', $destinasi->deskripsi) }}</textarea></div>
    <div class="mb-2">Harga Tiket <input type="number" name="harga_tiket" value="{{ old('harga_tiket', $destinasi->harga_tiket) }}"></div>
    <div class="mb-2">Kategori
        <select name="kategori">
            @foreach (['Alam', 'Budaya', 'Buatan'] as $kategori)
                <option value="{{ $kategori }}" {{ old('kategori', $destinasi->kategori) == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2">
        Gambar Saat Ini<br>
        @if($destinasi->gambar)
            <img src="{{ asset('storage/' . $destinasi->gambar) }}" width="150" alt="{{ $destinasi->nama_destinasi }}">
        @else
            <em>Belum ada gambar</em>
        @endif
    </div>
    <div class="mb-2">Ganti Gambar <input type="file" name="gambar"></div>
    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="{{ url('/destinasi') }}">Kembali</a>
</form>
@endsection