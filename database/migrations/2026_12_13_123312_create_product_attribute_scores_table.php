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
        Schema::create('product_attribute_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('category_attribute_id')
                ->constrained('category_attributes')
                ->cascadeOnDelete();

            // Skor hasil perhitungan otomatis
            $table->decimal('calculated_score', 5, 2)
                ->nullable();

            // Skor yang ditentukan admin
            $table->decimal('manual_score', 5, 2)
                ->nullable();

            // Skor akhir yang digunakan sistem
            $table->decimal('final_score', 5, 2)
                ->nullable();

            $table->boolean('is_manual')->default(false);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique([
                'product_id',
                'category_attribute_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attribute_scores');
    }
};
