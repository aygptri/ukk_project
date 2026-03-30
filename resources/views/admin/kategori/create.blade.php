@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Tambah Kategori</h3>
</div>

<div class="page-content">
    <div class="card">
        @if ($errors->any())
        <div class="card-body">
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" required  value="{{ old('nama_kategori') }}">
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"  value="{{ old('keterangan') }}"></textarea>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.kategori') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
