<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\LogAktivitas;

class PantauanController extends Controller
{
        public function index(Request $request)
    {
        $query = DB::table('data_peminjaman')
            ->join('users','users.id','=','data_peminjaman.user_id')
            ->join('alat','alat.id','=','data_peminjaman.alat_id')
            ->join('kategori','kategori.id','=','data_peminjaman.kategori_id')
            ->select(
                'data_peminjaman.id',
                'users.name as peminjam',
                'alat.nama_alat',
                'data_peminjaman.req_stok',
                'data_peminjaman.status',
                'kategori.nama_kategori',
                'data_peminjaman.tanggal_pinjam'
            );

        if ($request->user_id) {
            $query->where('data_peminjaman.user_id', $request->user_id);
        }

        if ($request->from && $request->to) {
            $query->whereBetween('data_peminjaman.tanggal_pinjam', [
                $request->from,
                $request->to
            ]);
        }

        $pantauan = $query->orderByDesc('data_peminjaman.id')->paginate(10)->withQueryString();

        $users = DB::table('users')->orderBy('name')->get();

        return view('petugas.index', compact('pantauan','users'));
    }


            public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak,dipinjam,selesai'
        ]);

        DB::transaction(function () use ($request, $id) {

            $peminjaman = DB::table('data_peminjaman')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                abort(404);
            }

            if (in_array($peminjaman->status, ['dipinjam', 'selesai','ditolak'])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'status' => 'Peminjaman sudah '.$peminjaman->status
                ]);
            }

            if ($request->status === 'dipinjam') {

                $alat = DB::table('alat')
                    ->where('id', $peminjaman->alat_id)
                    ->lockForUpdate()
                    ->first();

                if ($alat->stok < $peminjaman->req_stok) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'stok' => 'Stok alat tidak mencukupi'
                    ]);
                }

                DB::table('alat')
                    ->where('id', $peminjaman->alat_id)
                    ->decrement('stok', $peminjaman->req_stok);
            }

            DB::table('data_peminjaman')
                ->where('id', $id)
                ->update([
                    'status' => $request->status,
                    'updated_at' => now()
                ]);

               $statusBaru = $request->status;

                $aksiMap = [
                    'disetujui' => 'Setujui',
                    'ditolak'   => 'Tolak',
                    'dipinjam'  => 'Dipinjam',
                ];

                if (isset($aksiMap[$statusBaru])) {
                   LogAktivitas::create([
                        'user_id'   => auth()->id(),
                        'aksi'      => $aksiMap[$statusBaru],
                        'tabel'     => 'data_peminjaman',
                        'data_id'   => $id,
                        'deskripsi' => 'Mengubah status peminjaman menjadi ' . $statusBaru
                    ]);
                }
        });



        return back()->with('success','Status peminjaman berhasil diperbarui');
    }

    
        public function cetak(Request $request)
        {
            $query = DB::table('data_peminjaman')
                ->join('users','users.id','=','data_peminjaman.user_id')
                ->join('alat','alat.id','=','data_peminjaman.alat_id')
                ->select(
                    'users.name as peminjam',
                    'alat.nama_alat',
                    'data_peminjaman.req_stok',
                    'data_peminjaman.status',
                    'data_peminjaman.tanggal_pinjam'
                );

            if ($request->user_id) {
                $query->where('data_peminjaman.user_id', $request->user_id);
            }

            if ($request->from && $request->to) {
                $query->whereBetween('data_peminjaman.tanggal_pinjam', [
                    $request->from,
                    $request->to
                ]);
            }

            $data = $query->get();

            $pdf = Pdf::loadView('petugas.pantauan_pdf', compact('data'))
                ->setPaper('A4','portrait');

            return $pdf->download('laporan-peminjaman.pdf');
        }


}
