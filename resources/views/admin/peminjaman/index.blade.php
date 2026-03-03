@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Data Peminjaman</h3>
</div>

<div class="page-content">
    <div class="card">
                    <div class="card-header">

        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary">
             Tambah Peminjaman
        </a>
            </div>
        <div class="card-body">


            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Kategori</th>
                        <th>Alat</th>
                        <th>barang dipinjam</th>
                        <th>Jenis</th>

                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_peminjaman as $d)
                        <tr>
                            <td>{{ $d->peminjam }}</td>
                            <td>{{ $d->nama_kategori }}</td>
                            <td>{{ $d->nama_alat }}</td>
                            <td>{{ $d->req_stok }}</td>
                            <td>
                                @if($d->jenis_peminjam)
                                    <span class="badge bg-info text-dark">
                                        {{ ucfirst($d->jenis_peminjam) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $d->tanggal_pinjam }}</td>
                            <td>{{ $d->tanggal_rencana_kembali }}</td>
                           <td>
                                <span class="badge 
                                    {{ 
                                        $d->status == 'menunggu' ? 'bg-secondary' :
                                        ($d->status == 'dipinjam' ? 'bg-warning' :
                                        ($d->status == 'ditolak' ? 'bg-danger' :
                                        'bg-success'))
                                    }}">
                                    {{ $d->status }}
                                </span>
                            </td>
                            <td>
                               
                                <form action="{{ route('admin.peminjaman.destroy',$d->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Data peminjaman belum ada
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
