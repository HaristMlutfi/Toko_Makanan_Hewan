@extends('layouts.app')
// ==========================================
// Nama  : Argyka Pratama
// NIM   : 10121175
// ==========================================
@section('title', 'Edit Produk')

@section('content')
    <div class="container">
        <h2>Edit Produk</h2>

        {{-- Menampilkan validasi error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ $product->nama_produk }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Jenis Hewan</label>
                <select name="jenis_hewan" class="form-control" required>
                    <option value="Kucing" {{ $product->jenis_hewan === 'Kucing' ? 'selected' : '' }}>Kucing</option>
                    <option value="Anjing" {{ $product->jenis_hewan === 'Anjing' ? 'selected' : '' }}>Anjing</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Berat</label>
                <div class="input-group">
                    <input type="number" name="berat" value="{{ $product->berat }}" class="form-control" required>
                    <div class="input-group-append">
                        <span class="input-group-text">gram</span>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ $product->harga }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ $product->stok }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Gambar Produk</label><br>
                @if ($product->gambar)
                    <img src="{{ asset('storage/' . $product->gambar) }}" alt="Gambar Produk" width="150" class="mb-2 d-block">
                @endif
                <input type="file" name="gambar" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/admin') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
