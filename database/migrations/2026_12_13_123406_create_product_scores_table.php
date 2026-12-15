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
        Schema::create('product_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('overall_score', 5, 2)
                ->nullable();

            // Skor setiap attribute group
            $table->json('group_scores')->nullable();

            $table->unsignedInteger('scored_attributes')
                ->default(0);

            $table->unsignedInteger('total_attributes')
                ->default(0);

            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_scores');
    }
};
