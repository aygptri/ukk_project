@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Data Alat</h3>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.alat.create') }}" class="btn btn-primary">
                Tambah Alat
            </a>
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
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                      
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alat as $a)
                    <tr>
                        <td>{{ $a->kode_alat }}</td>
                        <td>{{ $a->nama_alat }}</td>
                        <td>{{ $a->nama_kategori }}</td>
                        <td>{{ $a->stok }}</td>
                     
                        <td>
                            <form action="{{ route('admin.alat.destroy',$a->id) }}" method="POST" class="form-hapus">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            <a href="{{ route('admin.edit.editalat', $a->id) }}"
                            class="btn btn-warning btn-sm">Edit
                            </a>


                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $alat->links() }}
        </div>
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
