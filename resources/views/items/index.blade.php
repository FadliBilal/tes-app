@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>📋 Daftar Items</h1>
        </div>
    </div>

    <!-- Alert Messages -->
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

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Form Tambah Item -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">➕ Tambah Item Baru</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('items.store') }}" novalidate>
                        @csrf

                        <!-- Input Nama -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Nama Item <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}" 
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
                                value="{{ old('price') }}" 
                                placeholder="Masukkan harga..."
                            >
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-plus"></i> Tambah Item
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Items -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">📊 Daftar Item ({{ $items->count() }} item)</h5>
                </div>
                <div class="card-body">
                    @if ($items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center" style="width: 5%">ID</th>
                                        <th style="width: 40%">Nama</th>
                                        <th class="text-end" style="width: 20%">Harga</th>
                                        <th class="text-center" style="width: 35%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $item)
                                        <tr>
                                            <td class="text-center fw-bold">{{ $item->id }}</td>
                                            <td>{{ $item->name }}</td>
                                            <td class="text-end">
                                                @if ($item->price)
                                                    <span class="badge bg-info">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <!-- Tombol Edit -->
                                                <a 
                                                    href="{{ route('items.edit', $item->id) }}" 
                                                    class="btn btn-sm btn-warning"
                                                    title="Edit item"
                                                >
                                                    ✏️ Edit
                                                </a>

                                                <!-- Tombol Delete -->
                                                <form 
                                                    method="POST" 
                                                    action="{{ route('items.destroy', $item->id) }}" 
                                                    style="display: inline;"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        🗑️ Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center mb-0">
                            <i class="fas fa-info-circle"></i> Belum ada item. Silakan tambahkan item baru!
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
