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
        Schema::create('product_manuals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->string('title'); // Contoh: "Buku Panduan Pengguna", "Quick Start Guide"
            $table->string('language', 10)->default('id'); // id, en, dll.
            $table->string('file_path'); // Path relatif di disk public, misal: manuals/xyz.pdf
            $table->string('file_name')->nullable(); // Nama file asli saat diupload
            $table->unsignedBigInteger('file_size')->nullable(); // Dalam bytes
            $table->string('version', 50)->nullable(); // Opsional: v1.0, 2026
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['product_id', 'is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_manuals');
    }
};
