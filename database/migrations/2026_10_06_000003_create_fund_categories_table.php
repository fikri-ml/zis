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
        Schema::create('fund_categories', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('fund_type_id');
            $table->foreign('fund_type_id')->references('id')->on('fund_types')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('calculation_method')->default('NONE')->nullable();
            $table->decimal('rate', 8, 4)->default(0.0000)->nullable();
            $table->string('nisab_method')->default('NONE')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fund_categories');
    }
};
