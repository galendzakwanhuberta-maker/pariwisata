@extends('template')

@section('title', 'Tambah Destinasi')

@section('content')
<h4>Tambah Destinasi Wisata</h4>

@if ($errors->any())
    <ul class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="post" action="{{ route('destinasi.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-2">Nama Destinasi <input type="text" name="nama_destinasi" value="{{ old('nama_destinasi') }}"></div>
    <div class="mb-2">Lokasi <input type="text" name="lokasi" value="{{ old('lokasi') }}"></div>
    <div class="mb-2">Deskripsi <textarea name="deskripsi">{{ old('deskripsi') }}</textarea></div>
    <div class="mb-2">Harga Tiket <input type="number" name="harga_tiket" value="{{ old('harga_tiket') }}"></div>
    <div class="mb-2">Kategori
        <select name="kategori">
            @foreach (['Alam', 'Budaya', 'Buatan'] as $kategori)
                <option value="{{ $kategori }}" {{ old('kategori') == $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2">Gambar Destinasi <input type="file" name="gambar"></div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ url('/destinasi') }}">Kembali</a>
</form>
@endsection