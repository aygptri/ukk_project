@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Form Pengembalian Barang</h3>
</div>

<div class="page-content">
<div class="card">
<div class="card-body">

    @if($peminjaman)
    <form action="{{ route('dashboard.pengembalian.store') }}" method="POST">
        @csrf

        <input type="hidden" name="peminjaman_id" value="{{ $peminjaman->id }}">

        <div class="mb-3">
            <label>Alat</label>
            <input type="text" class="form-control" value="{{ $peminjaman->nama_alat }}" readonly>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text" class="form-control" value="{{ $peminjaman->nama_kategori }}" readonly>
        </div>

        <div class="mb-3">
            <label>Tanggal Rencana Kembali</label>
            <input type="text" class="form-control"
                value="{{ $peminjaman->tanggal_rencana_kembali }}" readonly>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="form-control" required>
        </div>

        <button class="btn btn-primary">Kembalikan</button>
    </form>
    @else
    <div class="alert alert-info">
        Tidak ada peminjaman aktif
    </div>
    @endif


</div>
</div>
</div>
@endsection
