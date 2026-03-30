@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Pantauan Peminjaman</h3>
</div>

<div class="card">
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form method="GET" action="{{ route('petugas.pantauan') }}" class="row g-2 mb-3">

            <div class="col-md-3">
                <select name="user_id" class="form-control">
                    <option value="">-- Semua User --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}"
                            {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <input type="date" name="from" class="form-control"
                    value="{{ request('from') }}">
            </div>

            <div class="col-md-2">
                <input type="date" name="to" class="form-control"
                    value="{{ request('to') }}">
            </div>

            <div class="col-md-2">
                <button class="btn btn-primary">Filter</button>
            </div>

            <div class="col-md-3 text-end">
                <a href="{{ route('petugas.pantauan.cetak', request()->query()) }}"
                class="btn btn-danger">
                    Cetak PDF
                </a>
            </div>

        </form>


        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Kategori</th>
                    <th>Alat</th>
                    <th>Jumlah pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            @foreach($pantauan as $p)
            @php
                $locked = in_array($p->status, ['dipinjam','dikembalikan','selesai','ditolak']);
            @endphp

                <form action="{{ route('petugas.pantauan.update',$p->id) }}" method="POST">

                @csrf
                @method('PUT')
                <tr>
                    <td>{{ $p->peminjam }}</td>
                    <td>{{ $p->nama_kategori }}</td>
                    <td>{{ $p->nama_alat }}</td>
                    <td>{{ $p->req_stok }}</td>

                    <td>
                        <span class="badge 
                            @if($p->status=='menunggu') bg-secondary
                            @elseif($p->status=='disetujui') bg-primary
                            @elseif($p->status=='dipinjam') bg-warning
                            @elseif($p->status=='ditolak') bg-danger
                            @elseif($p->status=='selesai') bg-success
                            @endif">
                            {{ ucfirst($p->status) }}
                        </span>


                        <select name="status" class="form-control mt-2" {{ $locked ? 'disabled' : '' }}>
                            @foreach(['menunggu','disetujui','dipinjam','ditolak'] as $s)
                                <option value="{{ $s }}" {{ $p->status==$s?'selected':'' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>

                    </td>

                    <td>
                       <button class="btn btn-sm btn-primary" {{ $locked ? 'disabled' : '' }}>
                            Update
                        </button>

                    </td>
                </tr>
                </form>
            @endforeach
            </tbody>
        </table>
        {{ $pantauan->links() }}

    </div>
</div>
@endsection
