<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;


class KategoriController extends Controller
{
    public function index()
    {
        $kategori = DB::table('kategori')
            ->orderBy('nama_kategori')
            ->paginate(10)->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

        public function create()
    {
        return view('admin.kategori.create');
    }


        public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategori,nama_kategori',
            'keterangan' => 'required|max:255|unique:kategori,keterangan',
        ],
        [
            'nama_kategori.unique' => 'Nama kategori sudah ada',
            'keterangan.unique' => 'Keterangan sudah digunakan',
        ]

        );

        DB::table('kategori')->insert([
            'nama_kategori' => $request->nama_kategori,
            'keterangan'    => $request->keterangan,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        $kategoriId = DB::getPdo()->lastInsertId();

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Tambah',
            'tabel'     => 'kategori',
            'data_id'   => $kategoriId,
            'deskripsi' => 'Menambahkan kategori ' . $request->nama_kategori
        ]);

        return redirect()->route('admin.kategori');
    }


        public function edit($id)
    {
        $kategori = DB::table('kategori')->where('id', $id)->first();

        return view('admin.edit.editkategori', compact('kategori'));
    }

        public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|max:100'
        ]);

        DB::table('kategori')
            ->where('id', $id)
            ->update([
                'nama_kategori' => $request->nama_kategori,
                'keterangan'    => $request->keterangan,
                'updated_at'    => now(),
            ]);

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Edit',
            'tabel'     => 'kategori',
            'data_id'   => $id,
            'deskripsi' => 'Mengedit kategori ' . $request->nama_kategori
        ]);

        return redirect()->route('admin.kategori')
            ->with('success', 'Kategori berhasil diupdate');
    }



            public function destroy($id)
    {
        $kategori = DB::table('kategori')->where('id', $id)->first();

        if (!$kategori) {
            return back()->with('error', 'Kategori tidak ditemukan');
        }

        $jumlahAlat = DB::table('alat')
            ->where('kategori_id', $id)
            ->count();

        if ($jumlahAlat > 0) {
            return back()->with(
                'error',
                'Kategori tidak bisa dihapus karena masih digunakan oleh alat'
            );
        }

        DB::table('kategori')->where('id', $id)->delete();

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Hapus',
            'tabel'     => 'kategori',
            'data_id'   => $id,
            'deskripsi' => 'Menghapus kategori ' . $kategori->nama_kategori
        ]);

        return redirect()->route('admin.kategori')
            ->with('success', 'Kategori berhasil dihapus');
    }


}
