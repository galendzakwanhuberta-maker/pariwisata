@extends('template')
@section('title', 'Destinasi Wisata Indonesia')

@push('styles')
    <link rel="stylesheet" href="/css/destinasi.css">
@endpush

@section('content')
<div class="destinasi-grid">
    @foreach($destinasis as $destinasi)
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">{{ $destinasi->nama_destinasi }}</h3>
                <p class="card-lokasi">{{ $destinasi->lokasi }}</p>
            </div>
            <div class="card-footer">
                <span class="price">Rp {{ $destinasi->harga_tiket }}</span>
                <button class="btn-add">Lihat Detail</button>
            </div>
        </div>
    @endforeach
</div>
@endsection