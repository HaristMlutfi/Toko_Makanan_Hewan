@extends('layouts.app')
// ==========================================
// Nama  : Argyka Pratama
// NIM   : 10121175
// ==========================================
@section('title', 'Dashboard')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Card -->
<div class="row">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Produk</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProduk }}</div>
          </div>
          <div class="col-auto">
            <i class="fas fa-box fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Tabel Produk</h1>
  <a href="{{ route('products.create') }}" class="btn btn-success">
    + Tambah Produk
  </a>
</div>

<!-- Table -->
<div class="card shadow mt-4">
  <div class="card-body">
    <div class="table-responsive">
      <form action="{{ url('/admin') }}" method="GET" class="mb-4 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari produk..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i>
        </button>
    </form>
      <table class="table table-bordered" width="100%" cellspacing="0">
        <thead class="thead-light">
          <tr>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Jenis Hewan</th>
            <th>Berat</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($products as $product)
          <tr>
            <td>
              @if ($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" width="100" alt="Gambar Produk">
              @else
                <span class="text-muted">Tidak ada</span>
              @endif
            </td>
            <td>{{ $product->nama_produk }}</td>
            <td>{{ $product->jenis_hewan }}</td>
            <td>
              @if ($product->berat >= 1000)
                {{ $product->berat / 1000 }} kg
              @else
                {{ $product->berat }} g
              @endif
            </td>
            <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
            <td>{{ $product->stok }}</td>
            <td>
              <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
              </a>
              <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->nama_produk }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                  <i class="fas fa-trash"></i> Hapus
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center">Tidak ada produk tersedia.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
      <div class="mt-3">
        {{ $products->links() }}
    </div>

    </div>
  </div>
</div>
@endsection
