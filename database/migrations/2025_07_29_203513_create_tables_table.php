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
    // 1. Tabel meja
    Schema::create('tables', function (Blueprint $table) {
        $table->id();
        $table->uuid('uuid')->unique();
        $table->string('name'); // Meja 1, Meja 2
        $table->string('code')->unique(); // untuk barcode/QR
        $table->enum('status', ['available', 'occupied'])->default('available');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
