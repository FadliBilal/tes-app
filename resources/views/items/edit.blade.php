@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">✏️ Edit Item (ID: {{ $item->id }})</h5>
                </div>

                <div class="card-body">
                    <!-- Alert Error -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi Kesalahan:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Form Edit -->
                    <form method="POST" action="{{ route('items.update', $item->id) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Input Nama -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Nama Item <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                value="{{ old('name', $item->name) }}" 
                                placeholder="Masukkan nama item..."
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Harga -->
                        <div class="mb-3">
                            <label for="price" class="form-label fw-bold">Harga</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                class="form-control @error('price') is-invalid @enderror" 
                                id="price" 
                                name="price" 
                                value="{{ old('price', $item->price) }}" 
                                placeholder="Masukkan harga..."
                            >
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Tanggal -->
                        <div class="alert alert-light border">
                            <small class="text-muted">
                                <strong>Dibuat:</strong> {{ $item->created_at->format('d/m/Y H:i') }}<br>
                                <strong>Diperbarui:</strong> {{ $item->updated_at->format('d/m/Y H:i') }}
                            </small>
                        </div>

                        <!-- Tombol -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                💾 Simpan Perubahan
                            </button>
                            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                                ← Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
