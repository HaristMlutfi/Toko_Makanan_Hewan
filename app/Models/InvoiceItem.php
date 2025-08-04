<?php
// ==========================================
// Nama  : Harist Muhammad Lutfi
// NIM   : 10121191
// ==========================================
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use HasFactory;

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    protected $fillable = [
        'invoice_id',
        'nama_produk',
        'harga',
        'quantity',
        'subtotal',
    ];


}
