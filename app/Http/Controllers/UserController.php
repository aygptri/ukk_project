<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;
use Spatie\Permission\Models\Role;


class UserController extends Controller
{
    public function index()
    {
        return view('admin.user');
    }

    public function tampil()
    {
                $users = User::with('roles')
            ->select('id','name','email','jenis_peminjam','is_protected')
            ->latest()
            ->limit(50)
            ->get();


        return view('admin.manajamenuser', compact('users'));
    }

        public function store(Request $request)
    {
                $data = $request->validate([
            'name'            => 'required|string',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|min:6',
            'role'            => 'required|exists:roles,name',
            'jenis_peminjam'  => 'nullable|in:guru,siswa,umum',
        ]);

        if ($request->role === 'peminjam' && !$request->jenis_peminjam) {
            return back()
                ->withErrors(['jenis_peminjam' => 'Jenis peminjam wajib dipilih'])
                ->withInput();
        }
 

        $data['password'] = Hash::make($data['password']);

        $user = User::create([
            'name'           => $data['name'],
            'email'          => $data['email'],
            'password'       => $data['password'],
            'jenis_peminjam' => $data['role'] === 'peminjam'
                                ? $data['jenis_peminjam']
                                : null,
        ]);


        $user->assignRole($request->role);

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Tambah',
            'tabel'     => 'users',
            'data_id'   => $user->id,
            'deskripsi' => 'Menambahkan user ' . $user->name
        ]);

        return redirect()->route('admin.manajamenuser')
            ->with('success','User berhasil ditambahkan');
    }


    public function edit(User $user)
    {
        return view('admin.edit.edituser', compact('user'));
    }

        
        public function update(Request $request, User $user)
    {
        if ($user->is_protected && !Auth::user()->is_protected) {
            return back()->with(
                'error',
                'Data Super Admin tidak bisa diubah'
            );
        }

        $data = $request->validate([
            'name'     => 'required|string',
            'password' => 'nullable|min:6',
            'role'     => 'required|exists:roles,name',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        if (!$user->is_protected) {
            $user->syncRoles([$request->role]);
        }

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Edit',
            'tabel'     => 'users',
            'data_id'   => $user->id,
            'deskripsi' => 'Mengedit user ' . $user->name
        ]);

        return redirect()->route('admin.manajamenuser')
            ->with('success','User updated');
    }



     public function destroy(User $user)
    {
        if ($user->is_protected) {
            return back()->with(
                'error',
                'User ini adalah Super Admin dan tidak bisa dihapus'
            );
        }

        $masihPinjam = $user->peminjaman()
            ->where('status', 'dipinjam')
            ->exists();

        if ($masihPinjam) {
            return back()->with(
                'error',
                'User masih memiliki peminjaman aktif dan tidak bisa dihapus'
            );
        }
        $nama = $user->name;
        $id   = $user->id;

        $user->delete();

        LogAktivitas::create([
            'user_id'   => Auth::id(),
            'aksi'      => 'Hapus',
            'tabel'     => 'users',
            'data_id'   => $id,
            'deskripsi' => 'Menghapus user ' . $nama
        ]);

        return back()->with('success','User berhasil dihapus');
    }



}
