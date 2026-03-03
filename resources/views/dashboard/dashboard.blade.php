@extends('layouts.app')

@section('content')
<div class="page-heading">
    <h3>Dashboard</h3>
</div>

<div class="page-content">

    @if($notifTenggat->count() > 0)
        <div class="alert alert-danger">
            <strong>⚠ Hari ini adalah batas pengembalian!</strong>
            <ul>
                @foreach($notifTenggat as $item)
                    <li>
                        {{ $item->nama_alat }} harus dikembalikan hari ini
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
      
        <div class="page-content">
                <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Alat Dipinjam</h6>
                    <h2 class="text-warning">{{ $totalDipinjam }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Menunggu</h6>
                    <h2 class="text-primary">{{ $totalMenunggu }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Dikembalikan</h6>
                    <h2 class="text-success">{{ $totalDikembalikan }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        
        <div class="card-body">
            <p>tabel data peminjaman anda</p>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Kategori</th>
                        <th>Alat</th>
                        <th>barang dipinjam</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                      
                    </tr>
                </thead>
                <tbody>
                    @forelse($data_peminjaman as $d)
                        <tr>
                            <td>{{ $d->peminjam }}</td>
                            <td>{{ $d->nama_kategori }}</td>
                            <td>{{ $d->nama_alat }}</td>
                            <td>{{ $d->req_stok }}</td>
                            <td>{{ $d->tanggal_pinjam }}</td>
                            <td>{{ $d->tanggal_rencana_kembali }}</td>
                            <td>
                                <span class="badge 
                                    @if($d->status == 'dipinjam') bg-warning
                                    @elseif($d->status == 'menunggu') bg-secondary
                                    @elseif($d->status == 'ditolak') bg-danger
                                    @else bg-success
                                    @endif">
                                    {{ ucfirst($d->status) }}
                                </span>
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

            <div class="card mt-4">
    <div class="card-body">
        <p>Riwayat Pengembalian Anda</p>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Alat</th>
                    <th>Tanggal Kembali</th>
                    <th>Denda</th>
                   
                </tr>
            </thead>
            <tbody>
                @forelse($data_pengembalian as $k)
                    <tr>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->nama_alat }}</td>
                        <td>{{ $k->tanggal_kembali }}</td>
                        <td>
                            @if($k->denda > 0)
                                Rp {{ number_format($k->denda,0,',','.') }}
                            @else
                                -
                            @endif
                        </td>
                       
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data pengembalian
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


        </div>
    </div>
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