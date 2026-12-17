<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handbook_chapters', function (Blueprint $table): void {
            $table->id();
            $table->string('anchor', 60)->unique();
            $table->string('title', 80);
            $table->string('short_title', 40);
            $table->jsonb('blocks');
            $table->jsonb('checklist');
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedSmallInteger('position')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handbook_chapters');
    }
};
