@extends('layouts.app')

@section('content')
<div class="card-header">
    <h4>Manajamen User</h4>
</div>
<div class="card">
    
    <div class="card-body">
        <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
                 Tambah User
            </a>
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
                                class="form-hapus">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $users->links() }}
    </div>
</div>

<script>
document.querySelectorAll('.form-hapus').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Yakin hapus?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endsection
