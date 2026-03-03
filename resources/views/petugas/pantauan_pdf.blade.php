<!DOCTYPE html>
<html>
<head>
    <style>
        table { width:100%; border-collapse: collapse; }
        th,td { border:1px solid #000; padding:6px; font-size:12px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3 align="center">LAPORAN PEMINJAMAN</h3>

<table>
    <thead>
        <tr>
            <th>User</th>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Tanggal Pinjam</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{ $d->peminjam }}</td>
            <td>{{ $d->nama_alat }}</td>
            <td>{{ $d->req_stok }}</td>
            <td>{{ ucfirst($d->status) }}</td>
            <td>{{ $d->tanggal_pinjam }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
