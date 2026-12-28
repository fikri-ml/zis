<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masjids', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('code', 32)->unique();
            $table->string('name');
            $table->string('city');
            $table->string('address');
            $table->string('hijri_year', 16)->default('1447H');
            $table->string('posko_label')->default('Ramadhan 1447H - Posko ZIS');
            $table->string('amil_name');

            // Default ZIS rates
            $table->unsignedBigInteger('fitrah_uang_per_jiwa')->default(45000);
            $table->decimal('fitrah_beras_kg_per_jiwa', 6, 2)->default(2.50);
            $table->unsignedBigInteger('fidyah_per_hari')->default(45000);

            // 58mm thermal receipt template config
            $table->string('receipt_header_title')->default('PANITIA ZIS RAMADHAN 1447H');
            $table->string('receipt_header_subtitle')->nullable();
            $table->text('receipt_footer_dua')->nullable();
            $table->string('receipt_footer_note')->default('Jazakumullahu Khairan Katsiran');

            // Bluetooth thermal printer config
            $table->boolean('printer_connected')->default(false);
            $table->string('printer_device_name')->default('RPP02N-58mm');
            $table->unsignedSmallInteger('printer_paper_width_mm')->default(58);

            // Mustahik distribution targets
            $table->unsignedInteger('mustahik_target_kk')->default(100);
            $table->unsignedInteger('mustahik_terverifikasi_kk')->default(0);
            $table->unsignedInteger('mustahik_tersalurkan_kk')->default(0);
            $table->decimal('mustahik_alokasi_beras_kg', 10, 2)->default(500);
            $table->unsignedBigInteger('mustahik_alokasi_dana_rp')->default(30000000);
            $table->string('mustahik_prioritas_asnaf')->default('Fakir, Miskin, Ibnu Sabil');

            $table->timestamps();
        });

        Schema::create('masjid_user', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['masjid_id', 'user_id']);
        });

        Schema::create('zis_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('masjid_id')->constrained('masjids')->cascadeOnDelete();
            $table->foreignUlid('amil_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('receipt_no', 48)->unique();
            $table->string('muzakki_name');
            $table->string('phone', 32)->nullable();
            $table->string('category', 32);
            $table->unsignedInteger('jiwa_count')->default(0);
            $table->unsignedBigInteger('zakat_uang_amount')->default(0);
            $table->decimal('zakat_beras_kg', 8, 2)->default(0);
            $table->unsignedBigInteger('infak_amount')->default(0);
            $table->unsignedBigInteger('total_uang')->default(0);
            $table->string('payment_method', 24)->default('Tunai');
            $table->string('status', 16)->default('LUNAS');
            $table->string('amil_name');
            $table->timestamps();

            $table->index(['masjid_id', 'created_at']);
            $table->index(['masjid_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zis_transactions');
        Schema::dropIfExists('masjid_user');
        Schema::dropIfExists('masjids');
    }
};
