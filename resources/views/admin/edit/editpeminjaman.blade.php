@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Edit Peminjaman</h3>
</div>

<div class="page-content">
    <form action="{{ route('admin.edit.updatepeminjaman',$peminjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Rencana Tanggal Kembali</label>
            <input type="date" name="tanggal_rencana_kembali"
                   value="{{ $peminjaman->tanggal_rencana_kembali }}"
                   class="form-control" required>
        </div>

    

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.peminjaman') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
