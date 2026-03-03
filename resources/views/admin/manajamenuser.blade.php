@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Manajamen User</h4>
    </div>

    <div class="card-body">
         @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>no</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Jenis Peminjam</th>
                    <th>Aksi</th>

                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->getRoleNames()->first() ?? '-' }} </td>
                    <td>
                        @if($user->hasRole('peminjam'))
                            {{ ucfirst($user->jenis_peminjam ?? '-') }}
                        @else
                            -
                        @endif
                    </td>


                    <td>
                        <a href="{{ route('admin.user.edit',$user) }}" 
                        class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        @if(!$user->is_protected)
                            <form action="{{ route('admin.manajamen.destroy',$user) }}" 
                                method="POST" 
                                class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus?')">
                                    Hapus
                                </button>
                            </form>
                        @else
                            <span class="badge bg-dark">Super Admin</span>
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
