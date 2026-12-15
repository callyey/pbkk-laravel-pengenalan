<?php

namespace App\Http\Controllers;

use App\Models\Registrant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    public function index()
    {
        return view('registrasi', [
            'registrants' => Registrant::orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'nama'     => ['required', 'string', 'min:3', 'max:120'],
                'nrp'      => ['required', 'string', 'min:5', 'max:30', 'unique:registrants,nrp'],
                'email'    => ['required', 'email', 'max:120', 'unique:registrants,email'],
                'kelas'    => ['required', 'string', 'in:PBKK A,PBKK B,PBKK C,PBKK D,PBKK E'],
                'telepon'  => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],
            ],
            [
                'nama.required'      => 'Nama lengkap wajib diisi.',
                'nama.min'           => 'Nama lengkap minimal 3 karakter.',
                'nrp.required'       => 'NRP / NIM wajib diisi.',
                'nrp.unique'         => 'NRP / NIM tersebut sudah terdaftar.',
                'email.required'     => 'Alamat email wajib diisi.',
                'email.email'        => 'Format alamat email tidak valid.',
                'email.unique'       => 'Alamat email tersebut sudah digunakan.',
                'kelas.required'     => 'Silakan pilih kelas PBKK.',
                'telepon.required'   => 'Nomor telepon wajib diisi.',
                'telepon.regex'      => 'Nomor telepon hanya boleh berisi angka (9–20 karakter).',
                'password.required'  => 'Kata sandi wajib diisi.',
                'password.min'       => 'Kata sandi minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]
        );

        Registrant::create([
            'nama'     => $validated['nama'],
            'nrp'      => $validated['nrp'],
            'email'    => $validated['email'],
            'kelas'    => $validated['kelas'],
            'telepon'  => $validated['telepon'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('registrasi.index')
            ->with('success', 'Registrasi berhasil! Data ' . $validated['nama'] . ' telah divalidasi dan disimpan ke database.');
    }
}
