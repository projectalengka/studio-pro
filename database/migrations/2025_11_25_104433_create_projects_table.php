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
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Nama Project
        $table->string('client_name'); // Nama Klien
        $table->string('category'); // Kategori (Logo, Web, dll)
        $table->string('status')->default('todo'); // Status (Todo, Done)
        $table->decimal('price', 15, 2)->default(0); // Harga
        $table->date('deadline'); // Tanggal Deadline
        $table->string('brief_file')->nullable(); // Upload File Brief
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
