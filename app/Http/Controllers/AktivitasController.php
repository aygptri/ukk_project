<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;

class AktivitasController extends Controller
{
    public function index()
    {
        $log = LogAktivitas::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.aktivitas.index', compact('log'));
    }
}
