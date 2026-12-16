<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campers', function (Blueprint $table): void {
            $table->id();
            $table->string('brand', 60);
            $table->string('model_name', 60);
            $table->string('slug', 80)->unique();
            $table->string('class_key', 80)->unique();
            $table->string('body_type', 20);
            $table->unsignedSmallInteger('units_count')->default(1);
            $table->string('status', 20)->default('draft');
            $table->unsignedSmallInteger('position')->default(0)->index();

            $table->jsonb('main_photo')->nullable();
            $table->jsonb('gallery')->default('[]');
            $table->jsonb('floor_plan')->nullable();
            $table->boolean('photos_are_illustrative')->default(false);

            $table->unsignedSmallInteger('seats')->nullable();
            $table->unsignedSmallInteger('sleeps')->nullable();
            $table->unsignedSmallInteger('length_cm')->nullable();
            $table->string('gearbox', 20)->nullable();
            $table->string('licence_category', 5)->nullable();
            $table->unsignedSmallInteger('production_year')->nullable();
            $table->jsonb('best_for')->default('[]');
            $table->string('beds_summary')->nullable();
            $table->jsonb('highlights')->default('[]');
            $table->string('alternative_question')->nullable();
            $table->foreignId('alternative_id')->nullable()->constrained('campers')->nullOnDelete();

            $table->text('living_area')->nullable();
            $table->text('above_living_area')->nullable();
            $table->text('above_cab')->nullable();
            $table->text('kitchen')->nullable();
            $table->text('bathroom')->nullable();
            $table->text('rear')->nullable();

            $table->jsonb('equipment_inside')->default('[]');
            $table->jsonb('equipment_outside')->default('[]');

            $table->string('engine')->nullable();
            $table->unsignedSmallInteger('gross_weight_kg')->nullable();
            $table->string('heating')->nullable();
            $table->unsignedSmallInteger('water_tank_l')->nullable();
            $table->string('windows')->nullable();
            $table->string('power_supply')->nullable();
            $table->string('storage_space')->nullable();
            $table->string('specs_note')->nullable();

            $table->string('seo_title', 70)->nullable();
            $table->string('seo_description', 160)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campers');
    }
};
