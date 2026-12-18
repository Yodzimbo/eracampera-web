<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Terminy sezonu są w `periods` od 2026-12-16, a `dates_label` nikt już nie czyta ani nie zapisuje (BACKWARD_COMPATIBILITY.md).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seasons', function (Blueprint $table): void {
            $table->dropColumn('dates_label');
        });
    }

    /** Wraca pusta kolumna, jak po migracji okresów: tekstu terminów nie da się odtworzyć. */
    public function down(): void
    {
        Schema::table('seasons', function (Blueprint $table): void {
            $table->string('dates_label')->nullable();
        });
    }
};
