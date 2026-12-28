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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('campaign_type')->default('TIMED'); // TIMED | OPEN_GOAL
            $table->foreignUlid('fund_category_id')->nullable()->constrained('fund_categories')->nullOnDelete();
            $table->foreignUlid('content_category_id')->nullable()->constrained('content_categories')->nullOnDelete();
            $table->decimal('target_amount', 15, 2)->default(0.00);
            $table->decimal('collected_amount', 15, 2)->default(0.00);
            $table->unsignedInteger('donors_count')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('thumbnail')->nullable();
            $table->text('description')->nullable();
            $table->longText('story')->nullable();
            $table->string('status')->default('DRAFT'); // DRAFT | PUBLISHED | PAUSED | COMPLETED | ARCHIVED
            $table->boolean('is_featured')->default(false);

            // Donation Limits & Presets
            $table->decimal('min_donation', 15, 2)->default(10000.00);
            $table->decimal('max_donation', 15, 2)->nullable();
            $table->json('donation_presets')->nullable(); // Array of [{label: 'Paket Hemat', amount: 10000}, ...]

            // SEO Friendly Fields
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
        Schema::dropIfExists('campaigns');
    }
};
