@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Edit Kategori</h3>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.kategori.update',$kategori->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori"
                           value="{{ $kategori->nama_kategori }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control">{{ $kategori->keterangan }}</textarea>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('admin.kategori') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
