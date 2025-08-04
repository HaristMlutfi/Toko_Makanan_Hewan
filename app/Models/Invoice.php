<?php
// ==========================================
// Nama  : Harist Muhammad Lutfi
// NIM   : 10121191
// ==========================================
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    protected $fillable = [
        'invoice_number',
        'nama',
        'alamat',
        'total',
        'detail',
    ];
}
