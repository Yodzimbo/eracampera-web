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
        Schema::create('legal_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 30)->unique();
            $table->string('title', 120);
            $table->text('content')->nullable();
            $table->string('file_path')->nullable();
            $table->string('status', 20)->default('draft');
            $table->date('effective_from')->nullable();
            $table->date('reviewed_at')->nullable();
            $table->timestamps();
        });

        // Bez treści: projektów dokumentów nie ma w publicznym repozytorium.
        DB::table('legal_documents')->insert([
            ['key' => 'rental_terms', 'title' => 'Ogólne Warunki Najmu kampera'],
            ['key' => 'rental_agreement', 'title' => 'Wzór umowy najmu'],
            ['key' => 'site_terms', 'title' => 'Regulamin serwisu'],
            ['key' => 'privacy_policy', 'title' => 'Polityka prywatności'],
            ['key' => 'cookie_policy', 'title' => 'Polityka cookies'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_documents');
    }
};
