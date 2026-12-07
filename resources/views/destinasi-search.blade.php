@extends('template')

@section('title', 'Hasil Pencarian Destinasi')

@section('content')

<form action="{{ route('destinasi.search') }}" method="get" class="mb-3">
    <input type="text" name="kata" placeholder="Cari nama atau lokasi..." value="{{ $cari }}">
    <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
</form>

@if($jumlah_destinasi > 0)
    <div class="alert alert-success">
        Ditemukan <strong>{{ $jumlah_destinasi }}</strong> data dengan kata: <strong>{{ $cari }}</strong>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr><th>No</th><th>Nama Destinasi</th><th>Lokasi</th><th>Harga Tiket</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($data_destinasi as $d)
                <tr>
                    <td>{{ ++$no }}</td>
                    <td>{{ $d->nama_destinasi }}</td>
                    <td>{{ $d->lokasi }}</td>
                    <td>Rp {{ number_format($d->harga_tiket, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('destinasi.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('destinasi.destroy', $d->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin mau dihapus?')" type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>{{ $data_destinasi->links() }}</div>
    <div><strong>Jumlah Destinasi: {{ $jumlah_destinasi }}</strong></div>
@else
    <div class="alert alert-warning">
        <h4>Data {{ $cari }} tidak ditemukan</h4>
        <a href="/destinasi" class="btn btn-warning">Kembali</a>
    </div>
@endif

@endsection