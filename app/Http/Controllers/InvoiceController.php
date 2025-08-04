<?php
// ==========================================
// Nama  : Harist Muhammad Lutfi
// NIM   : 10121191
// ==========================================
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;

class InvoiceController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect('/')->with('error', 'Keranjang kosong');
        }

        return view('checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect('/')->with('error', 'Keranjang kosong');
        }

        $total = collect($cart)->sum(fn($item) => $item['harga'] * $item['quantity']);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'total' => $total,
        ]);

        foreach ($cart as $item) {
            $invoice->items()->create([
                'nama_produk' => $item['nama_produk'],
                'quantity' => $item['quantity'],
                'harga' => $item['harga'],
                'subtotal' => $item['harga'] * $item['quantity'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('invoice.show', $invoice->id);
    }

    public function show($id)
    {
        $invoice = Invoice::with('items')->findOrFail($id);
        return view('invoice', compact('invoice'));
    }
}
