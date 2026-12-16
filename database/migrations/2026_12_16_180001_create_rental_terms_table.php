<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_terms', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('min_driver_age')->nullable();
            $table->unsignedSmallInteger('min_license_years')->nullable();
            $table->unsignedInteger('deposit_grosze')->nullable();
            $table->string('deposit_method')->nullable();
            $table->unsignedSmallInteger('deposit_return_days')->nullable();
            $table->unsignedSmallInteger('deposit_settlement_days')->nullable();
            $table->unsignedInteger('damage_excess_grosze')->nullable();
            $table->unsignedSmallInteger('advance_percent')->nullable();
            $table->unsignedSmallInteger('advance_due_days')->nullable();
            $table->unsignedSmallInteger('balance_due_days')->nullable();
            $table->unsignedInteger('service_fee_grosze')->nullable();
            $table->string('mileage_limit')->nullable();
            $table->string('pet_policy', 20)->nullable();
            $table->unsignedInteger('pet_fee_grosze')->nullable();
            $table->jsonb('excluded_countries')->default('[]');
            $table->jsonb('cancellation_tiers')->default('[]');
            $table->jsonb('extra_charges')->default('[]');
            $table->timestamps();
        });

        // Jeden rekord na całą stronę: powstaje tutaj, a drugiego baza nie przyjmie.
        DB::statement('ALTER TABLE rental_terms ADD CONSTRAINT rental_terms_single_row CHECK (id = 1)');
        DB::table('rental_terms')->insert(['id' => 1]);
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_terms');
    }
};
