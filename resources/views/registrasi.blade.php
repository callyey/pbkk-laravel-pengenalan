@extends('layouts.app')

@section('title', 'Form Registrasi & Validasi — PBKK Laravel')

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-dark text-white p-3 rounded-top-4">
                    <h2 class="h5 fw-bold mb-0">
                        <i class="fa-solid fa-user-plus text-danger me-2"></i>Form Registrasi Mahasiswa PBKK
                    </h2>
                    <small class="text-white-50">Dilengkapi validasi server-side Laravel &amp; proteksi @csrf</small>
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <div class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i>Terdapat kesalahan pada input:</div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('registrasi.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                class="form-control @error('nama') is-invalid @enderror" placeholder="Contoh: Budi Santoso" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="nrp" class="form-label fw-semibold">NRP / NIM <span class="text-danger">*</span></label>
                                <input type="text" id="nrp" name="nrp" value="{{ old('nrp') }}"
                                    class="form-control @error('nrp') is-invalid @enderror" placeholder="5025241099" required>
                                @error('nrp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="kelas" class="form-label fw-semibold">Kelas PBKK <span class="text-danger">*</span></label>
                                <select id="kelas" name="kelas" class="form-select @error('kelas') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach (['PBKK A', 'PBKK B', 'PBKK C', 'PBKK D', 'PBKK E'] as $kls)
                                        <option value="{{ $kls }}" {{ old('kelas') === $kls ? 'selected' : '' }}>{{ $kls }}</option>
                                    @endforeach
                                </select>
                                @error('kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" placeholder="nama@student.test" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telepon" class="form-label fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="text" id="telepon" name="telepon" value="{{ old('telepon') }}"
                                class="form-control @error('telepon') is-invalid @enderror" placeholder="081234567890" required>
                            @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Sandi <span class="text-danger">*</span></label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control" placeholder="Ulangi kata sandi" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-laravel w-100 py-2 fw-semibold">
                            <i class="fa-solid fa-paper-plane me-1"></i> Daftar Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="h5 fw-bold mb-0">
                            <i class="fa-solid fa-users text-danger me-2"></i>Daftar Pendaftar Tervalidasi
                        </h3>
                        <span class="badge bg-dark rounded-pill px-3 py-2">{{ $registrants->count() }} Mahasiswa</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama &amp; Email</th>
                                    <th>NRP</th>
                                    <th>Kelas</th>
                                    <th>Telepon</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($registrants as $index => $reg)
                                    <tr>
                                        <td class="text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $reg->nama }}</div>
                                            <div class="small text-muted">{{ $reg->email }}</div>
                                        </td>
                                        <td><span class="code-pill">{{ $reg->nrp }}</span></td>
                                        <td><span class="badge badge-laravel">{{ $reg->kelas }}</span></td>
                                        <td class="small">{{ $reg->telepon }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada data pendaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 small">
                    <h4 class="h6 fw-bold mb-2"><i class="fa-solid fa-shield-halved text-success me-1"></i> Aturan Validasi yang Diterapkan</h4>
                    <ul class="mb-0 text-muted">
                        <li><code>nama</code>: wajib diisi, minimal 3 karakter.</li>
                        <li><code>nrp</code> &amp; <code>email</code>: wajib diisi, format valid, dan <code>unique</code> pada tabel <code>registrants</code>.</li>
                        <li><code>kelas</code>: wajib memilih salah satu kelas <code>PBKK A</code> s.d. <code>PBKK E</code>.</li>
                        <li><code>telepon</code>: wajib diisi sesuai pola numerik (9–20 digit).</li>
                        <li><code>password</code>: minimal 6 karakter, cocok dengan <code>password_confirmation</code>, dan di-hash dengan <code>Hash::make()</code>.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
