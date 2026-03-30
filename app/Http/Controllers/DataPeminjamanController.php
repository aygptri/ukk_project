<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;


class DataPeminjamanController extends Controller
{
  
            public function dashboard()
    {
        
        $data_peminjaman = DB::table('data_peminjaman')
            ->join('users','users.id','=','data_peminjaman.user_id')
            ->join('kategori','kategori.id','=','data_peminjaman.kategori_id')
            ->join('alat','alat.id','=','data_peminjaman.alat_id')
            ->select(
                'users.name as peminjam',
                'kategori.nama_kategori',
                'alat.nama_alat',
                'users.jenis_peminjam',
                'data_peminjaman.req_stok',
                'data_peminjaman.tanggal_pinjam',
                'data_peminjaman.tanggal_rencana_kembali',
                'data_peminjaman.status',
            )
            ->where('data_peminjaman.user_id', auth()->id())
            ->orderByDesc('data_peminjaman.id')
              ->paginate(10);
            

       
        $data_pengembalian = DB::table('data_pengembalian')
            ->join('data_peminjaman','data_peminjaman.id','=','data_pengembalian.peminjaman_id')
            ->join('kategori','kategori.id','=','data_peminjaman.kategori_id')
            ->join('alat','alat.id','=','data_peminjaman.alat_id')
            ->where('data_peminjaman.user_id', auth()->id())
            ->select(
                'kategori.nama_kategori',
                'alat.nama_alat',
                'data_pengembalian.tanggal_kembali',
                'data_pengembalian.denda'
            )
            ->orderByDesc('data_pengembalian.id')
            ->get();

        
        $totalDipinjam = DB::table('data_peminjaman')
            ->where('status','dipinjam')
            ->where('user_id', auth()->id())
            ->count();

        $totalMenunggu = DB::table('data_peminjaman')
            ->where('status','menunggu')
            ->where('user_id', auth()->id())
            ->count();

        $totalDikembalikan = DB::table('data_peminjaman')
            ->whereIn('status',['dikembalikan','selesai'])
            ->where('user_id', auth()->id())
            ->count();

            $notifTenggat = DB::table('data_peminjaman')
        ->join('alat','alat.id','=','data_peminjaman.alat_id')
        ->where('data_peminjaman.user_id', auth()->id())
        ->where('data_peminjaman.status','dipinjam')
        ->whereDate('data_peminjaman.tanggal_rencana_kembali', today())
        ->select('alat.nama_alat','data_peminjaman.tanggal_rencana_kembali')
        ->get();


        return view('dashboard.dashboard', compact(
            'data_peminjaman',
            'data_pengembalian',
            'totalDipinjam',
            'totalMenunggu',
            'totalDikembalikan',
            'notifTenggat',

        ));
    }

        public function dashboard_peminjaman()
    {
        $data_peminjaman = DB::table('data_peminjaman')
            ->leftJoin('users', 'users.id', '=', 'data_peminjaman.user_id')
            ->leftJoin('kategori', 'kategori.id', '=', 'data_peminjaman.kategori_id')
            ->leftJoin('alat', 'alat.id', '=', 'data_peminjaman.alat_id')
            ->select(
                'users.name as peminjam',
                'kategori.nama_kategori',
                'alat.nama_alat',
                'users.jenis_peminjam',
                'data_peminjaman.req_stok',
                'data_peminjaman.tanggal_pinjam',
                'data_peminjaman.tanggal_rencana_kembali',
                'data_peminjaman.status'
            )
            ->where('data_peminjaman.user_id', auth()->id())
            ->orderByDesc('data_peminjaman.id')
            ->paginate(10);
       

        $kategori = Kategori::orderBy('nama_kategori')->get();
        $alat = Alat::where('stok', '>', 0)->orderBy('nama_alat')->get();

        return view('dashboard.peminjaman', compact(
            'data_peminjaman',
            'kategori',
            'alat'
        ));
    }
        public function getAlatByKategori($kategoriId)
    {
        $alat = Alat::where('kategori_id', $kategoriId)
                    ->orderBy('nama_alat')
                    ->get(['id', 'nama_alat', 'stok', 'kode_alat']);
        
        return response()->json($alat);
    }


        public function index()
    {
        $data_peminjaman = DB::table('data_peminjaman')
            ->leftJoin('users', 'users.id', '=', 'data_peminjaman.user_id')
            ->leftJoin('kategori', 'kategori.id', '=', 'data_peminjaman.kategori_id')
            ->leftJoin('alat', 'alat.id', '=', 'data_peminjaman.alat_id')
            ->select(
                'data_peminjaman.id',
                'users.name as peminjam',
                'kategori.nama_kategori',
                'alat.nama_alat',
                'users.jenis_peminjam',
                'data_peminjaman.req_stok',
                'data_peminjaman.tanggal_pinjam',
                'data_peminjaman.tanggal_rencana_kembali',
                'data_peminjaman.status',
                'alat.stok',
            )
            ->orderByDesc('data_peminjaman.id')
            ->limit(50)
            ->paginate(10);
            

        return view('admin.peminjaman.index', compact('data_peminjaman'));
    }

            public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'alat_id' => 'required|exists:alat,id',
            'req_stok' => 'required|integer|min:1',
             'tanggal_rencana_kembali' => [
            'required',
            'date',
            'after_or_equal:today',
            function ($attribute, $value, $fail) {
                $maxTanggal = now()->addDays(14)->toDateString();

                if ($value > $maxTanggal) {
                    $fail('Peminjaman hanya bisa maksimal 2 minggu (14 hari).');
                        }
                    }
                ],
        ]);

        DB::transaction(function () use ($request, &$peminjamanId) {

            $alat = DB::table('alat')
                ->where('id', $request->alat_id)
                ->lockForUpdate()
                ->first();

            if ($alat->stok < $request->req_stok) {
                throw ValidationException::withMessages([
                    'req_stok' => 'Jumlah stok tidak mencukupi. Stok tersedia: '.$alat->stok,
                ]);
            }

            DB::table('data_peminjaman')->insert([
                'user_id' => auth()->id(),
                'kategori_id' => $request->kategori_id,
                'alat_id' => $request->alat_id,
                'tanggal_pinjam' => now(),
                'tanggal_rencana_kembali' => $request->tanggal_rencana_kembali,
                'status' => 'menunggu',
                'req_stok' => $request->req_stok,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $peminjamanId = DB::getPdo()->lastInsertId();
        });

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Ajukan',
            'tabel'     => 'data_peminjaman',
            'data_id'   => $peminjamanId,
            'deskripsi' => 'Mengajukan peminjaman alat ID '.$request->alat_id
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Peminjaman berhasil diajukan');
    }
 
        public function createAdmin()
    {
        $users = DB::table('users')->orderBy('name')->get();
        $kategori = Kategori::orderBy('nama_kategori')->get();
        $alat = Alat::where('stok','>',0)->orderBy('nama_alat')->get();

        return view('admin.peminjaman.create', compact(
            'users','kategori','alat'
        ));
    }

        public function storeAdmin(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'kategori_id' => 'required|exists:kategori,id',
            'alat_id' => 'required|exists:alat,id',
            'req_stok' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_rencana_kembali' => [
                'required',
                'date',
                'after_or_equal:tanggal_pinjam',
                function ($attribute, $value, $fail) use ($request) {
                    $maxTanggal = Carbon::parse($request->tanggal_pinjam)
                                    ->addDays(14)
                                    ->toDateString();

                    if ($value > $maxTanggal) {
                        $fail('Peminjaman maksimal hanya 2 minggu.');
                    }
                }
            ],
        ]);

        DB::transaction(function () use ($request) {

            $alat = DB::table('alat')
                ->where('id', $request->alat_id)
                ->lockForUpdate()
                ->first();

            if ($alat->stok < $request->req_stok) {
                throw ValidationException::withMessages([
                    'req_stok' => 'Stok alat tidak mencukupi'
                ]);
            }

            DB::table('alat')
                ->where('id', $request->alat_id)
                ->decrement('stok', $request->req_stok);

            DB::table('data_peminjaman')->insert([
                'user_id' => $request->user_id,
                'kategori_id' => $request->kategori_id,
                'alat_id' => $request->alat_id,
                'req_stok' => $request->req_stok,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_rencana_kembali' => $request->tanggal_rencana_kembali,
                'status' => 'dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.peminjaman')
            ->with('success','Peminjaman berhasil ditambahkan (langsung dipinjam)');
    }



        public function destroy($id)
    {
        DB::transaction(function () use ($id, &$peminjaman) {

            $peminjaman = DB::table('data_peminjaman')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if ($peminjaman->status === 'dipinjam') {
                DB::table('alat')
                    ->where('id', $peminjaman->alat_id)
                    ->increment('stok', $peminjaman->req_stok);
            }


            DB::table('data_peminjaman')
                ->where('id', $id)
                ->delete();
        });

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Hapus',
            'tabel'     => 'data_peminjaman',
            'data_id'   => $id,
            'deskripsi' => 'Menghapus data peminjaman dan mengembalikan stok'
        ]);

        return back()->with('success', 'Data peminjaman dihapus & stok dikembalikan');
    }


}
