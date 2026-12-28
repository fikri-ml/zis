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
        Schema::create('qurban_packages', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $table->foreignUlid('fund_category_id')->nullable()->constrained('fund_categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->nullable()->unique();
            $table->enum('animal_type', ['KAMBING', 'DOMBA', 'SAPI_SEEKOR', 'SAPI_KOLEKTIF', 'UNTA'])->default('KAMBING');
            $table->string('weight_range')->nullable();
            $table->decimal('price', 15, 2);
            $table->decimal('operational_fee', 15, 2)->default(0);
            $table->integer('max_capacity')->default(1);
            $table->integer('stock')->default(0);
            $table->string('target_location')->nullable();
            $table->string('image')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qurban_packages');
    }
};
