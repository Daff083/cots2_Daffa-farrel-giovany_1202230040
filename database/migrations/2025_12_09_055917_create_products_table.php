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
    $table->string('name');
    $table->integer('price');
    $table->timestamps();
});
    }
// membatalkan migrasi dengan menghapus tabel products
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
