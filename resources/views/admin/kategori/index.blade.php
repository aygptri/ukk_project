@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Data Kategori</h3>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-header">
               <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
                Tambah kategori
            </a>
        </div>

        <div class="card-body">
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Keterangan</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kategori as $k)
                    <tr>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->keterangan }}</td>
                        <td>
                            <form action="{{ route('admin.kategori.destroy',$k->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            <a href="{{ route('admin.kategori.edit', $k->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                            </a>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            
        </div>
    </div>
</div>
@endsection
