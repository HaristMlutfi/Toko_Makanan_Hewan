@extends('layouts.app')
// ==========================================
// Nama  : Argyka Pratama
// NIM   : 10121175
// ==========================================
@section('title', 'Produk Baru')

@section('content')
<div class="container mt-4">
  <h2>Tambah Produk</h2>

  {{-- Tampilkan error jika ada --}}
  @if ($errors->any())
      <div class="alert alert-danger">
          <ul class="mb-0">
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label>Nama Produk</label>
      <input type="text" name="nama_produk" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Jenis Hewan</label>
      <select name="jenis_hewan" class="form-control" required>
        <option value="Kucing">Kucing</option>
        <option value="Anjing">Anjing</option>
      </select>
    </div>

    <div class="form-group">
      <label>Berat</label>
      <div class="input-group">
          <input type="number" name="berat" class="form-control" required>
          <div class="input-group-append">
              <span class="input-group-text">gram</span>
          </div>
      </div>
    </div>

    <div class="form-group">
      <label>Harga</label>
      <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Stok</label>
      <input type="number" name="stok" class="form-control" required>
    </div>

    <div class="form-group">
      <label>Gambar Produk</label>
      <input type="file" name="gambar" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ url('/admin') }}" class="btn btn-secondary">Kembali</a>
  </form>
</div>
@endsection
