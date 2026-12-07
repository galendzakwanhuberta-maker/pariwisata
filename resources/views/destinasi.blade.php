@extends('template')

@section('title', 'Destinasi Wisata Indonesia')

@section('content')

@if(session('pesan'))
    <div class="alert alert-success">{{ session('pesan') }}</div>
@endif

<a href="{{ route('destinasi.create') }}" class="btn btn-primary mb-3">+ Tambah Destinasi</a>

<h3>5 Destinasi Terbaru</h3>
<table class="table table-bordered">
    <thead>
        <tr><th>Nama Destinasi</th><th>Lokasi</th><th>Kategori</th><th>Harga Tiket</th></tr>
    </thead>
    <tbody>
        @foreach($destinasi_terbaru as $d)
            <tr>
                <td>{{ $d->nama_destinasi }}</td>
                <td>{{ $d->lokasi }}</td>
                <td>{{ $d->kategori }}</td>
                <td>Rp {{ number_format($d->harga_tiket, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<hr>

<form action="{{ route('destinasi.search') }}" method="get" class="mb-2">
    <input type="text" name="kata" placeholder="Cari nama atau lokasi...">
    <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
</form>

<form method="GET" action="{{ url('/destinasi') }}" class="mb-3">
    <select name="lokasi" onchange="this.form.submit()">
        <option value="semua" {{ !request('lokasi') || request('lokasi') == 'semua' ? 'selected' : '' }}>Semua Lokasi</option>
        @foreach($daftar_lokasi as $lokasi)
            <option value="{{ $lokasi }}" {{ request('lokasi') == $lokasi ? 'selected' : '' }}>{{ $lokasi }}</option>
        @endforeach
    </select>
</form>

<h3>Daftar Destinasi Wisata</h3>
@if($destinasis->isEmpty())
    <div class="alert alert-warning">Tidak ada destinasi yang ditemukan.</div>
@else
    <div class="row row-cols-1 row-cols-md-3 g-3 mb-3">
        @foreach($destinasis as $destinasi)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    @if($destinasi->gambar)
                        <img src="{{ asset('storage/' . $destinasi->gambar) }}"
                             class="card-img-top" alt="{{ $destinasi->nama_destinasi }}"
                             style="height:180px; object-fit:cover;">
                    @else
                        <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center"
                             style="height:180px;">Tidak ada gambar</div>
                    @endif
                    <div class="card-body">
                        <span class="badge bg-success mb-2">{{ $destinasi->kategori }}</span>
                        <h5 class="card-title">{{ $destinasi->nama_destinasi }}</h5>
                        <p class="card-text text-muted mb-1">{{ $destinasi->lokasi }}</p>
                        <p class="card-text fw-bold">Rp {{ number_format($destinasi->harga_tiket, 0, ',', '.') }}</p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="{{ route('destinasi.edit', $destinasi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('destinasi.destroy', $destinasi->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin mau dihapus?')" type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div>{{ $destinasis->links() }}</div>
    <div><strong>Jumlah Destinasi: {{ $destinasis->total() }}</strong></div>
@endif

<div class="border p-3 mt-4">
    <h3>Statistik Destinasi</h3>
    <p>Total Destinasi: {{ $total_destinasi }}</p>
    <p>Total Harga Semua Tiket: Rp {{ number_format($total_harga, 0, ',', '.') }}</p>
    <p>Harga Tertinggi: Rp {{ number_format($harga_tertinggi, 0, ',', '.') }}</p>
    <p>Harga Terendah: Rp {{ number_format($harga_terendah, 0, ',', '.') }}</p>
</div>

@endsection