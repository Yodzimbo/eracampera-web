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
        Schema::create('company_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('legal_name')->nullable();
            $table->string('legal_form')->nullable();
            $table->string('registered_address')->nullable();
            $table->string('nip', 13)->nullable();
            $table->string('regon', 14)->nullable();
            $table->string('pickup_address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('emergency_phone', 30)->nullable();
            $table->boolean('emergency_phone_is_24h')->default(false);
            $table->string('contact_hours')->nullable();
            $table->string('pickup_hours')->nullable();
            $table->string('return_hours')->nullable();
            $table->string('response_time')->nullable();
            $table->text('directions')->nullable();
            $table->text('customer_parking')->nullable();
            $table->string('map_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('google_reviews_url')->nullable();
            $table->text('inquiry_privacy_notice')->nullable();
            $table->timestamps();
        });

        // Jeden rekord na całą stronę: powstaje tutaj, a drugiego baza nie przyjmie.
        DB::statement('ALTER TABLE company_settings ADD CONSTRAINT company_settings_single_row CHECK (id = 1)');
        DB::table('company_settings')->insert(['id' => 1]);
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};
