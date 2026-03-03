@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>admin Peminjaman</h3>
</div>

    <div class="page-content">
        <div class="card">

        <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Gagal mengajukan peminjaman!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.peminjaman.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>user</label>
                        <select name="user_id" id="user" class="form-control" required>
                            <option value="">-- Pilih User --</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="kategori_id" id="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-3">
                        <label>Alat</label>
                        <select name="alat_id" id="alat" class="form-control" required>
                            <option value="">-- Pilih Alat --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Jumlah Pinjam</label>
                        <input type="number" name="req_stok" class="form-control"
                            min="1" required>
                    </div>




                    <div class="mb-3">
                        <label>Tanggal pinjam</label>
                        <input type="date" name="tanggal_pinjam" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label>Tanggal Rencana Kembali</label>
                        <input type="date" name="tanggal_rencana_kembali" class="form-control" required>
                    </div>

                    <button class="btn btn-primary">
                        Ajukan Peminjaman
                    </button>
                </form>

            </div>
    </div>
    </div>


    <script>
    document.getElementById('kategori').addEventListener('change', function () {
        let kategoriId = this.value;
        let alatSelect = document.getElementById('alat');

        alatSelect.innerHTML = '<option value="">Loading...</option>';

        if (!kategoriId) {
            alatSelect.innerHTML = '<option value="">-- Pilih Alat --</option>';
            return;
        }

        fetch(`/dashboard/alat-by-kategori/${kategoriId}`)
            .then(response => response.json())
            .then(data => {
                alatSelect.innerHTML = '<option value="">-- Pilih Alat --</option>';

                if (data.length === 0) {
                    alatSelect.innerHTML = '<option value="">Tidak ada alat</option>';
                    return;
                }

                data.forEach(alat => {
                    let option = document.createElement('option');
                    option.value = alat.id;

                    if (alat.stok > 0) {
                        option.text = `${alat.nama_alat} (Stok: ${alat.stok})`;
                    } else {
                        option.text = `${alat.nama_alat} (HABIS)`;
                        option.disabled = true;
                    }

                    alatSelect.appendChild(option);
                });
            });
    });
    </script>

@endsection