@extends('layouts.app')

@section('title', 'Hello World — Pengenalan Framework Laravel')

@section('content')
    <section class="hero-laravel p-4 p-md-5 mb-4 shadow">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-danger bg-opacity-75 px-3 py-2 mb-3">
                    <i class="fa-brands fa-laravel me-1"></i> PBKK — Pengenalan Framework Laravel
                </span>
                <h1 class="display-5 fw-bold mb-3">Hello, World! Selamat Datang di Laravel</h1>
                <p class="lead text-white-50 mb-4">
                    Implementasi instalasi Laravel, konsep Routing (Closure &amp; Controller), pemisahan tampilan dengan Blade Template Engine, akses data via Eloquent ORM, serta Form Registrasi disertai Validasi.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('halo.juga') }}" class="btn btn-laravel btn-lg px-4">
                        <i class="fa-solid fa-layer-group me-2"></i>Lihat Halo Juga (Blade)
                    </a>
                    <a href="{{ route('registrasi.index') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="fa-solid fa-user-plus me-2"></i>Coba Form Registrasi
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white bg-opacity-10 rounded-4 p-4 border border-white border-opacity-25">
                    <h6 class="text-uppercase text-white-50 fw-semibold mb-3">Info Lingkungan</h6>
                    <div class="d-flex justify-content-between py-2 border-bottom border-white border-opacity-10">
                        <span>Framework</span>
                        <span class="fw-bold">Laravel {{ $laravelVersion }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom border-white border-opacity-10">
                        <span>Runtime PHP</span>
                        <span class="fw-bold">PHP {{ $phpVersion }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom border-white border-opacity-10">
                        <span>Data Produk (Eloquent)</span>
                        <span class="fw-bold">{{ $productCount }} item</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <span>Pendaftar Tervalidasi</span>
                        <span class="fw-bold">{{ $registrantCount }} mahasiswa</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0"><i class="fa-solid fa-route text-danger me-2"></i>Daftar Implementasi Rute &amp; MVC</h2>
            <span class="badge badge-laravel px-3 py-2">routes/web.php</span>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 card-hover">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">1. Router Closure</span>
                            <span class="code-pill">GET /hello-world</span>
                        </div>
                        <h5 class="card-title fw-bold">Hello, World!</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Mengembalikan respons HTML <code class="text-danger">&lt;h1&gt;Hello, World!&lt;/h1&gt;</code> langsung dari closure function di <code>routes/web.php</code>.
                        </p>
                        <a href="{{ route('hello.world') }}" class="btn btn-sm btn-outline-dark mt-2">
                            Buka /hello-world <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 card-hover">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">2. Router Closure</span>
                            <span class="code-pill">GET /halo</span>
                        </div>
                        <h5 class="card-title fw-bold">Halo, bro (Router)</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Implementasi tutorial <em>Laravel Hallo Bro</em> tahap pertama dengan mengembalikan teks <code>Halo, bro</code> langsung dari router.
                        </p>
                        <a href="{{ route('halo.bro') }}" class="btn btn-sm btn-outline-dark mt-2">
                            Buka /halo <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 card-hover">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-info text-dark">3. Controller</span>
                            <span class="code-pill">GET /halo-controller</span>
                        </div>
                        <h5 class="card-title fw-bold">Halo Juga via SiteController</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Memindahkan logika respon dari closure router ke method <code>SiteController::haloController()</code>.
                        </p>
                        <a href="{{ route('halo.controller') }}" class="btn btn-sm btn-outline-info text-dark mt-2">
                            Buka /halo-controller <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 card-hover">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary">4. Controller + Blade</span>
                            <span class="code-pill">GET /halo-juga</span>
                        </div>
                        <h5 class="card-title fw-bold">Halo Juga Bro (Blade View)</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Memisahkan tampilan ke <code>resources/views/halo_juga.blade.php</code> melalui <code>SiteController::haloJuga()</code>.
                        </p>
                        <a href="{{ route('halo.juga') }}" class="btn btn-sm btn-primary mt-2">
                            Buka /halo-juga <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 card-hover">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success">5. Full MVC Eloquent</span>
                            <span class="code-pill">GET /products</span>
                        </div>
                        <h5 class="card-title fw-bold">Display Produk (Slide PPT)</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Mengambil data tabel <code>products</code> via Eloquent Model <code>Product</code> di <code>ProductController</code> lalu dirender ke <code>product/display.blade.php</code>.
                        </p>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-success mt-2">
                            Buka /products <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 card-hover">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-danger">6. Form Validation</span>
                            <span class="code-pill">GET/POST /registrasi</span>
                        </div>
                        <h5 class="card-title fw-bold">Form Registrasi &amp; Validasi</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            Implementasi validasi input server-side Laravel (<code>required</code>, <code>email</code>, <code>unique</code>, <code>confirmed</code>), proteksi <code>@csrf</code>, dan simpan via Eloquent.
                        </p>
                        <a href="{{ route('registrasi.index') }}" class="btn btn-sm btn-laravel mt-2">
                            Buka /registrasi <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h3 class="h5 fw-bold mb-3"><i class="fa-solid fa-diagram-project text-danger me-2"></i>Alur Kerja Arsitektur MVC Laravel</h3>
            <div class="row g-3 text-center">
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-danger mb-1">1. Route</div>
                        <div class="small text-muted">Memetakan URL di <code>routes/web.php</code> ke Controller action.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-primary mb-1">2. Controller</div>
                        <div class="small text-muted">Menerima request, menjalankan validasi &amp; logika aplikasi.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-success mb-1">3. Model (Eloquent)</div>
                        <div class="small text-muted">Berinteraksi dengan database SQLite/MySQL via ORM.</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="fw-bold text-dark mb-1">4. Blade View</div>
                        <div class="small text-muted">Merender antarmuka HTML dinamis ke browser pengguna.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
