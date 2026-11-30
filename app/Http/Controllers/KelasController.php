<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'guru' => Anggota::where('is_guru', true)->first(),
            'anggota' => Anggota::where('is_guru', false)->orderBy('urutan')->get(),
            'fotoKelas' => 'Kelas.jpg', // contoh: 'kelas.jpg' (file di public/foto)
        ]);
    }
}
