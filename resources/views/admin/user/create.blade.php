@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Tambah User</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required  value="{{ old('name') }}">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" id="roleSelect">
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="peminjam">Peminjam</option>
                </select>
            </div>

        <div class="form-group" id="jenisPeminjamBox" style="display:none">
            <label>Jenis Peminjam</label>
            <select name="jenis_peminjam" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="guru">Guru</option>
                <option value="siswa">Siswa</option>
                <option value="umum">Umum</option>
            </select>
        </div>

        <script>
        document.getElementById('roleSelect').addEventListener('change', function () {
            document.getElementById('jenisPeminjamBox').style.display =
                this.value === 'peminjam' ? 'block' : 'none';
        });
        </script>



            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
