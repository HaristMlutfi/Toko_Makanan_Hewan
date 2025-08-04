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
    <title>BuddyPet - Invoice</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
        }

        .invoice-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .invoice-header {
            border-bottom: 2px solid #212529;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .total-row th {
            background-color: #212529;
            color: #fff;
        }

        .btn-back {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="invoice-card mx-auto" style="max-width: 800px;">
            <div class="invoice-header">
                <h3 class="mb-1">Invoice: <strong>{{ $invoice->invoice_number }}</strong></h3>
                <p class="mb-0"><i class="bi bi-calendar"></i> Tanggal: {{ $invoice->created_at->format('d M Y') }}</p>
            </div>

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                    <tr>
                        <td>{{ $item->nama_produk }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end">Rp {{ number_format($invoice->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>

            <a href="{{ url('/') }}" class="btn btn-dark btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
