<?php
// ==========================================
// Nama  : Harist Muhammad Lutfi
// NIM   : 10121191
// ==========================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('gambar')->nullable()->after('stok'); // bisa null jika belum diisi
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};
