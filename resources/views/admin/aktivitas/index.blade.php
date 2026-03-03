@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Log Aktivitas</h4>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Aksi</th>
                            <th>Tabel</th>
                            <th>Deskripsi</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($log as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>
                                    @if ($item->aksi === 'Tambah')
                                        <span class="badge bg-success">Tambah</span>
                                    @elseif ($item->aksi === 'Edit')
                                        <span class="badge bg-warning text-dark">Edit</span>
                                    @elseif ($item->aksi === 'Hapus')
                                        <span class="badge bg-danger">Hapus</span>
                                    @elseif ($item->aksi === 'Ajukan')
                                        <span class="badge bg-primary">Ajukan</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $item->aksi }}</span>
                                    @endif
                                </td>
                                <td>{{ $item->tabel }}</td>
                                <td>{{ $item->deskripsi }}</td>
                                <td>
                                    {{ $item->created_at->format('d-m-Y H:i') }}
                                    <br>
                                    <small class="text-muted">
                                        {{ $item->created_at->diffForHumans() }}
                                    </small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    Belum ada aktivitas
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
