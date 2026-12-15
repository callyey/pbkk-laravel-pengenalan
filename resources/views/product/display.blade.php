@extends('layouts.app')

@section('title', 'Display Produk (MVC Eloquent) — PBKK Laravel')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-success mb-1">Route &rarr; ProductController &rarr; Eloquent Product &rarr; product/display.blade.php</span>
            <h1 class="h3 fw-bold mb-0">Display Produk Laravel (MVC Eloquent)</h1>
        </div>
        <form method="GET" action="{{ route('products.index') }}" class="d-flex gap-2">
            <input type="text" name="q" class="form-control" value="{{ $keyword }}" placeholder="Cari nama atau kategori...">
            <button type="submit" class="btn btn-laravel px-3">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            @if ($keyword !== '')
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    <div class="row g-3">
        @forelse ($products as $product)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 rounded-4 card-hover">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-laravel">{{ $product->category }}</span>
                            <span class="badge bg-light text-dark border">Stok: {{ $product->stock }}</span>
                        </div>
                        <h5 class="card-title fw-bold mb-2">{{ $product->name }}</h5>
                        <p class="card-text text-muted small flex-grow-1">{{ $product->description }}</p>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <span class="fs-5 fw-bold text-danger">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="small text-muted">ID #{{ $product->id }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center py-4">
                    <i class="fa-solid fa-box-open fs-3 d-block mb-2"></i>
                    Tidak ada produk yang cocok dengan kata kunci <strong>"{{ $keyword }}"</strong>.
                </div>
            </div>
        @endforelse
    </div>
@endsection
