<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zis_transaction_items', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('zis_transaction_id')->constrained('zis_transactions')->cascadeOnDelete();
            $table->foreignUlid('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->string('category', 32);
            $table->unsignedInteger('jiwa_count')->default(0);
            $table->unsignedBigInteger('unit_rate')->default(0);
            $table->decimal('beras_rate_kg', 6, 2)->default(0);
            $table->unsignedBigInteger('amount_uang')->default(0);
            $table->decimal('amount_beras_kg', 8, 2)->default(0);
            $table->timestamps();

            $table->index(['masjid_id', 'category']);
            $table->index(['zis_transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zis_transaction_items');
    }
};
