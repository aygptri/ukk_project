@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Edit Alat</h3>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Nama Alat</label>
                        <input type="text" name="nama_alat"
                            value="{{ old('nama_alat', $alat->nama_alat) }}"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('kategori_id', $alat->kategori_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok"
                            value="{{ old('stok', $alat->stok) }}"
                            class="form-control" min="0" required>
                    </div>


                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.alat') }}" class="btn btn-secondary">Kembali</a>
                </form>

        </div>
    </div>
</div>
@endsection
