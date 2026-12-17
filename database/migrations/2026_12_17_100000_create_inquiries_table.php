<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table): void {
            $table->id();
            $table->uuid('external_ref')->unique();
            $table->string('source', 20);
            $table->string('camper_name')->nullable();
            $table->string('camper_class')->nullable();
            $table->date('pickup_date');
            $table->date('return_date');
            $table->unsignedSmallInteger('flexible_days')->default(0);
            $table->unsignedSmallInteger('people');
            $table->string('name', 200);
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->text('message')->nullable();
            $table->timestamp('consented_at');
            $table->string('landing_page')->nullable();
            $table->jsonb('utm')->default('{}');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
