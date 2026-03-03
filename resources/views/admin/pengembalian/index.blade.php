@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Data Pengembalian </h3>
</div>

<div class="page-content">
    <div class="card">
                    <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Kategori</th>
                            <th>Alat</th>
                            <th>Tanggal Kembali</th>
                            <th>Denda</th>
                           
                        </tr>
                    </thead>
                         <tbody>
                            @forelse($data_pengembalian as $d)
                            <tr>
                                <td>{{ $d->nama_peminjam }}</td>
                                <td>{{ $d->nama_kategori }}</td>
                                <td>{{ $d->nama_alat }}</td>
                                <td>{{ $d->tanggal_kembali }}</td>
                                <td>
                                    @if($d->denda > 0)
                                        Rp {{ number_format($d->denda,0,',','.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.pengembalian.destroy',$d->id) }}" 
                                        method="POST"
                                        onsubmit="return confirm('Hapus data pengembalian ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Data pengembalian belum ada
                                </td>
                            </tr>
                            @endforelse
                    </tbody>

                </table>
             </div>
        </div>
    </div>
@endsection
