@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Data Alat</h3>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.alat.create') }}" class="btn btn-primary">
                Tambah Alat
            </a>
        </div>

        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                      
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alat as $a)
                    <tr>
                        <td>{{ $a->kode_alat }}</td>
                        <td>{{ $a->nama_alat }}</td>
                        <td>{{ $a->nama_kategori }}</td>
                        <td>{{ $a->stok }}</td>
                     
                        <td>
                            <form action="{{ route('admin.alat.destroy',$a->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            <a href="{{ route('admin.edit.editalat', $a->id) }}"
                            class="btn btn-warning btn-sm">Edit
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
