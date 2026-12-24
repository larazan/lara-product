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
        Schema::create('product_affiliate_price_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_affiliate_id')
                ->constrained('product_affiliates')
                ->cascadeOnDelete();

            // Harga sebelum perubahan
            $table->decimal('old_price', 15, 2)->nullable();

            // Harga setelah perubahan
            $table->decimal('new_price', 15, 2);

            $table->string('currency', 3)->default('IDR');

            // Waktu perubahan harga
            $table->timestamp('recorded_at')->index();

            // Sumber perubahan: manual, scraper, api
            $table->string('source')->default('manual');

            $table->timestamps();

            $table->index([
                'product_affiliate_id',
                'recorded_at'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_affiliate_price_histories');
    }
};
