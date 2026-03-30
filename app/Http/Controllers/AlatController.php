<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;


class AlatController extends Controller
{
    public function index()
    {
        $alat = DB::table('alat')
            ->leftJoin('kategori','kategori.id','=','alat.kategori_id')
            ->select(
                'alat.id',
                'alat.kode_alat',
                'alat.nama_alat',
                'kategori.nama_kategori',
                'alat.stok'
               
            )
            ->orderBy('alat.nama_alat')
            ->paginate(10)->withQueryString();

        return view('admin.alat.index', compact('alat'));
    }

    public function create()
    {
        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.alat.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'kode_alat'   => 'required|unique:alat,kode_alat|integer',
            'nama_alat'   => 'required|unique:alat,nama_alat',
            'stok'        => 'required|integer',
        ],
        [
            'kategori_id.exists' => 'Kategori tidak valid',
            'kode_alat.unique'   => 'Kode alat sudah digunakan',
            'nama_alat.unique'   => 'Nama alat sudah ada',
            'kode_alat.integer'  => 'Kode alat harus berupa angka',
        ]

        );

        DB::table('alat')->insert([
            'kategori_id' => $request->kategori_id,
            'kode_alat'   => $request->kode_alat,
            'nama_alat'   => $request->nama_alat,
            'stok'        => $request->stok,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        $alatId = DB::getPdo()->lastInsertId();

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Tambah',
            'tabel'     => 'alat',
            'data_id'   => $alatId,
            'deskripsi' => 'Menambahkan alat ' . $request->nama_alat
        ]);

        return redirect()->route('admin.alat')->with('success','Data alat berhasil ditambahkan');
    }


        public function edit($id)
    {
        $alat = DB::table('alat')->where('id', $id)->first();
        $kategori = DB::table('kategori')->orderBy('nama_kategori')->get();

        return view('admin.edit.editalat', compact('alat','kategori'));
    }

        public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat'   => 'required|max:100',
            'kategori_id' => 'required|exists:kategori,id',
            'stok'        => 'required|integer|min:0',
        ]);

        DB::table('alat')
            ->where('id', $id)
            ->update([
                'nama_alat'   => $request->nama_alat,
                'kategori_id' => $request->kategori_id,
                'stok'        => $request->stok,
                'updated_at'  => now(),
            ]);

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Edit',
            'tabel'     => 'alat',
            'data_id'   => $id,
            'deskripsi' => 'Mengedit alat ' . $request->nama_alat
        ]);

        return redirect()->route('admin.alat')
            ->with('success','Data alat berhasil diupdate');
    }




        public function destroy($id)
    {
        $alat = DB::table('alat')->where('id', $id)->first();

        DB::table('alat')->where('id',$id)->delete();

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Hapus',
            'tabel'     => 'alat',
            'data_id'   => $id,
            'deskripsi' => 'Menghapus alat ' . $alat->nama_alat
        ]);

        return redirect()->route('admin.alat');
    }

}
