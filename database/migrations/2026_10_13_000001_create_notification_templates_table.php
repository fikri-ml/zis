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
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('event_key', 50)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_whatsapp_enabled')->default(true);
            $table->boolean('is_email_enabled')->default(true);

            // Email template fields
            $table->string('email_subject')->nullable();
            $table->longText('email_body')->nullable();

            // WhatsApp template fields
            $table->text('whatsapp_body')->nullable();

            // Dynamic placeholder variables
            $table->json('available_variables')->nullable();

            $table->integer('sort_order')->default(0);
            $table->foreignUlid('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_templates');
    }
};
