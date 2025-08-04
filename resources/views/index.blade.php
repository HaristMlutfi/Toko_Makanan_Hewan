<!DOCTYPE html>
// ==========================================
// Nama  : Argyka Pratama
// NIM   : 10121175
// ==========================================
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>BuddyPet - Home</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="./css/styles.css" rel="stylesheet" />
        <style>
            .pagination .page-link {
                background-color: #fff; /* Bootstrap bg-dark */
                color: #212529; /* Text putih */
                border-color: #212529;
            }

            .pagination .page-link:hover {
                background-color: #212529; /* Darker on hover */
                color: #fff;
            }

            .pagination .active .page-link {
                background-color: #212529; /* Aktif item */
                border-color: #212529;
                color: #fff;
            }

            .cart-button {
                background-color: #fff;
                color: #212529;
                border: 1px solid #212529;
                padding: 0.25rem 0.5rem;
                border-radius: 0.25rem;
                font-size: 0.875rem;
                line-height: 1;
                margin-right: 2px;
            }

            .cart-button:hover {
                background-color: #212529;
                color: #fff;
            }
        </style>
    </head>
    <body>
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="/">BuddyPet's Shop</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    </ul>
                    @php
                        $cart = session()->get('cart', []);
                        $totalItems = array_sum(array_column($cart, 'quantity'));
                        $totalHarga = collect($cart)->sum(function($item) {
                            return $item['harga'] * $item['quantity'];
                        });
                    @endphp

                    <div class="dropdown">
                        <button class="btn btn-outline-dark dropdown-toggle" type="button" id="cartDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi-cart-fill me-1"></i>
                            Cart
                            <span class="badge bg-dark text-white ms-1 rounded-pill">{{ $totalItems }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="cartDropdown" style="min-width: 300px;">
                            @if ($cart && count($cart))
                                @foreach ($cart as $id => $item)
                                    <li class="mb-2">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <strong>{{ $item['nama_produk'] }}</strong><br>
                                                <small>{{ $item['quantity'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</small><br>

                                                <form action="{{ route('cart.increase', $id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button class="cart-button">+</button>
                                                </form>

                                                <form action="{{ route('cart.decrease', $id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button class="cart-button">-</button>
                                                </form>

                                                <form action="{{ route('cart.remove', ['id' => $id]) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <button class="cart-button">🗑</button>
                                                </form>
                                            </div>
                                            <div>
                                                <span>Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach

                                <li><hr class="dropdown-divider"></li>
                                <li class="text-end fw-bold">Total: Rp {{ number_format($totalHarga, 0, ',', '.') }}</li>
                                <li class="mt-2 text-end">
                                    <form action="{{ route('checkout') }}" method="GET">
                                        <button class="btn btn-dark w-100">Buy Now</button>
                                    </form>
                                </li>

                            @else
                                <li class="text-center text-muted">Keranjang kosong</li>
                            @endif
                        </ul>
                    </div>

                </div>
            </div>
        </nav>
        <!-- Section-->
        <section class="py-5">
            <div class="container px-4 px-lg-5 mt-3">
                <div class="row justify-content-start">
                    <div class="col-md-6">
                        <form action="{{ url('/') }}" method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
                                <button class="btn btn-primary bg-dark" type="submit">Cari</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="container px-4 px-lg-5 mt-2">
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                    @foreach ($products as $product)
                        <div class="col mb-5">
                            <div class="card h-100">
                                <!-- Product image-->
                                <img class="card-img-top" src="{{ asset('storage/' . $product->gambar) }}" height="200" alt="{{ $product->nama_produk }}" />
                                <!-- Product details-->
                                <div class="card-body p-4">
                                    <div>
                                        <!-- Product name -->
                                        <h5 class="fw-bolder">{{ $product->nama_produk }}</h5>

                                        <!-- Product category -->
                                        Makanan {{ $product->jenis_hewan }}<br>

                                        <!-- Product price -->
                                        Harga: Rp {{ number_format($product->harga, 0, ',', '.') }}<br>

                                        <!-- Product weight -->
                                        Berat:
                                        @if ($product->berat >= 1000)
                                            {{ number_format($product->berat / 1000, 2) }} kg
                                        @else
                                            {{ $product->berat }} g
                                        @endif
                                    </div>
                                </div>

                                <!-- Product actions-->
                                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                    <div class="text-center">
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-dark mt-auto">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </section>
        <!-- Footer-->
        <footer class="py-2 bg-dark">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; BuddyPet's Shop 2025</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
