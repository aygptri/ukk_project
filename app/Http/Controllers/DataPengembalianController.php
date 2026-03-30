<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;

class DataPengembalianController extends Controller
{
            public function dashboard()
    {
        $peminjaman = DB::table('data_peminjaman')
            ->join('alat','alat.id','=','data_peminjaman.alat_id')
            ->join('kategori','kategori.id','=','data_peminjaman.kategori_id')
            ->where('data_peminjaman.user_id', Auth::id())
            ->where('data_peminjaman.status', 'dipinjam')
            ->select(
                'data_peminjaman.*',
                'alat.nama_alat',
                
                'kategori.nama_kategori'
            )
            ->first(); 

        return view('dashboard.pengembalian', compact('peminjaman'));
    }



        public function index()
    {
        $data_pengembalian = DB::table('data_pengembalian')
            ->join('data_peminjaman', 'data_peminjaman.id', '=', 'data_pengembalian.peminjaman_id')
            ->join('users', 'users.id', '=', 'data_peminjaman.user_id')
            ->join('kategori', 'kategori.id', '=', 'data_peminjaman.kategori_id')
            ->join('alat', 'alat.id', '=', 'data_peminjaman.alat_id')
            ->select(
                'users.name as nama_peminjam',
                'kategori.nama_kategori',
                'alat.nama_alat',
                'data_pengembalian.tanggal_kembali',
                'data_pengembalian.id',
                'data_pengembalian.denda'
            )
            ->orderByDesc('data_pengembalian.id')
            ->paginate(10)->withQueryString();

        return view('admin.pengembalian.index', compact('data_pengembalian'));
    }


         

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id'   => 'required|exists:data_peminjaman,id',
            'tanggal_kembali' => 'required|date',
        ]);

        DB::transaction(function () use ($request, &$pengembalianId) {


            $peminjaman = DB::table('data_peminjaman')
                ->where('id', $request->peminjaman_id)
                ->first();

        
            $tanggalRencana = Carbon::parse($peminjaman->tanggal_rencana_kembali);
            $tanggalKembali = Carbon::parse($request->tanggal_kembali);

            $hariTelat = $tanggalKembali->diffInDays($tanggalRencana, false);
            $hariTelat = $hariTelat < 0 ? abs($hariTelat) : 0;

            $denda = $hariTelat * 10000;

           
            DB::table('data_pengembalian')->insert([
                'peminjaman_id'   => $request->peminjaman_id,
                'tanggal_kembali' => $request->tanggal_kembali,
                'denda'           => $denda,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            
            $pengembalianId = DB::getPdo()->lastInsertId();

            DB::table('data_peminjaman')
                ->where('id', $request->peminjaman_id)
                ->update([
                    'status' => 'selesai',
                    'updated_at' => now(),
                ]);

            DB::table('alat')
                ->where('id', $peminjaman->alat_id)
                ->increment('stok', $peminjaman->req_stok);
        });

            LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Kembalikan',
            'tabel'     => 'data_pengembalian',
            'data_id'   => $pengembalianId,
            'deskripsi' => 'Mengajukan pengembalian alat'
        ]);


        return redirect()->route('dashboard')
            ->with('success', 'Pengembalian berhasil disimpan');
    }


            public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $pengembalian = DB::table('data_pengembalian')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$pengembalian) {
                abort(404);
            }

            $peminjaman = DB::table('data_peminjaman')
                ->where('id', $pengembalian->peminjaman_id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                throw new \Exception('Data peminjaman tidak ditemukan');
            }

            $alat = DB::table('alat')
                ->where('id', $peminjaman->alat_id)
                ->lockForUpdate()
                ->first();

        
            if ($alat->stok < $peminjaman->req_stok) {
                throw new \Exception('Stok tidak cukup untuk rollback pengembalian');
            }

        
            DB::table('alat')
                ->where('id', $peminjaman->alat_id)
                ->decrement('stok', $peminjaman->req_stok);

      
            DB::table('data_peminjaman')
                ->where('id', $peminjaman->id)
                ->update([
                    'status' => 'dipinjam',
                    'updated_at' => now()
                ]);

         
            DB::table('data_pengembalian')
                ->where('id', $id)
                ->delete();
        });

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Hapus',
            'tabel'     => 'data_pengembalian',
            'data_id'   => $id,
            'deskripsi' => 'Menghapus data pengembalian dan rollback stok'
        ]);

        return back()->with('success', 'Data pengembalian berhasil dihapus & status dikembalikan');
    }

}
