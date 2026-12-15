<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    /**
     * Tahap 1: Mengembalikan string langsung dari Controller.
     */
    public function haloController()
    {
        return 'halo juga, bro';
    }

    /**
     * Tahap 2: Memisahkan tampilan menggunakan Blade View (resources/views/halo_juga.blade.php).
     */
    public function haloJuga(Request $request)
    {
        $nama = trim((string) $request->query('nama', 'Bro'));
        if ($nama === '') {
            $nama = 'Bro';
        }

        return view('halo_juga', [
            'judul' => 'Halo Bro Laravel',
            'pesan' => 'halo juga, bro',
            'nama'  => $nama,
        ]);
    }
}
