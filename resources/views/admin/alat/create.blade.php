@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Tambah Alat</h3>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-body">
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
            <form action="{{ route('admin.alat.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Kode Alat</label>
                    <input type="text" name="kode_alat" class="form-control" required  value="{{ old('kode_alat') }}">
                </div>

                <div class="mb-3">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat" class="form-control" required value="{{ old('nama_alat') }}">
                </div>

                <div class="mb-3">
                    <label>Stok Total</label>
                    <input type="number" name="stok" class="form-control" required value="{{ old('stok') }}">
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.alat') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
