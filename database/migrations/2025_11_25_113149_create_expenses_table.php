<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('expenses', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nama Pengeluaran (ex: Bayar Listrik)
        $table->decimal('amount', 15, 2); // Jumlah Uang
        $table->date('date'); // Tanggal
        $table->string('category')->nullable(); // Kategori (Opsional, Software/Internet)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
