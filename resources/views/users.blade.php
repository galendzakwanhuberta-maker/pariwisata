@extends('template')

@section('title', 'Data Users')

@section('content')

@if(session('pesan'))
    <div class="alert alert-success">{{ session('pesan') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<h3>Data Users</h3>
<a href="{{ route('users.create') }}" class="btn btn-primary mb-3">+ Tambah User</a>

<table class="table table-bordered">
    <thead>
        <tr><th>No</th><th>Nama</th><th>Email</th><th>Level</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($users as $index => $u)
            <tr>
                <td>{{ $users->firstItem() + $index }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="badge {{ $u->level == 'admin' ? 'bg-danger' : 'bg-secondary' }}">{{ $u->level }}</span>
                </td>
                <td>
                    <a href="{{ route('users.edit', $u->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('users.destroy', $u->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin mau dihapus?')" type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div>{{ $users->links() }}</div>
<div><strong>Jumlah User: {{ $users->total() }}</strong></div>

@endsection