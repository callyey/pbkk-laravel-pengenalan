@extends('layouts.app')

@section('title', $judul)

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="bg-dark text-white p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-danger mb-2">Controller + Blade View</span>
                        <h1 class="h3 fw-bold mb-0">{{ $judul }}</h1>
                    </div>
                    <i class="fa-brands fa-laravel text-danger display-5"></i>
                </div>
                <div class="card-body p-4 p-md-5">
                    <div class="p-4 bg-light rounded-4 border text-center mb-4">
                        <p class="text-muted small text-uppercase mb-1">Output Blade View (<code>resources/views/halo_juga.blade.php</code>)</p>
                        <h2 class="display-6 fw-bold text-dark mb-2">{{ $pesan }}</h2>
                        <p class="mb-0 text-secondary">
                            Selamat belajar Framework Laravel, <strong class="text-danger">{{ $nama }}</strong>!
                        </p>
                    </div>

                    <form method="GET" action="{{ route('halo.juga') }}" class="row g-2 align-items-end mb-4">
                        <div class="col-sm-8">
                            <label for="nama" class="form-label fw-semibold small">Uji Parameter Query Dinamis (<code>?nama=...</code>)</label>
                            <input type="text" id="nama" name="nama" class="form-control" value="{{ $nama }}" placeholder="Masukkan nama Anda...">
                        </div>
                        <div class="col-sm-4">
                            <button type="submit" class="btn btn-laravel w-100">
                                <i class="fa-solid fa-paper-plane me-1"></i> Sapa Saya
                            </button>
                        </div>
                    </form>

                    <div class="border rounded-3 p-3 bg-white small">
                        <div class="fw-bold mb-2"><i class="fa-solid fa-circle-info text-primary me-1"></i> Alur Request Halaman Ini:</div>
                        <ol class="mb-0 ps-3 text-muted">
                            <li>Browser mengakses <span class="code-pill">GET /halo-juga</span></li>
                            <li><code>routes/web.php</code> mengarahkan ke <code>SiteController::class, 'haloJuga'</code></li>
                            <li><code>SiteController@haloJuga</code> menyiapkan data <code>$judul</code>, <code>$pesan</code>, <code>$nama</code></li>
                            <li>Blade Engine merender <code>resources/views/halo_juga.blade.php</code> menjadi HTML penuh</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
