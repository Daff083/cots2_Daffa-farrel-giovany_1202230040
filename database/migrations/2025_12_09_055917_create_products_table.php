<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // menjalankan migrasi untuk membuat tabel products
  public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        // TAMBAHAN: Kolom Relasi (Foreign Key)
        // constrained() artinya terhubung ke id di tabel categories
        // onDelete('cascade') artinya jika kategori dihapus, produk di dalamnya ikut terhapus
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); 
        
        $table->string('name');
        $table->integer('price');
        $table->integer('stock');
        $table->text('description')->nullable();
        $table->timestamps();
    });
}
// membatalkan migrasi dengan menghapus tabel products
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
