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
        Schema::table('seasons', function (Blueprint $table): void {
            $table->jsonb('periods')->default('[]');
            // Nazwę terminów liczymy z okresów. Kolumna zniknie w osobnej migracji (BACKWARD_COMPATIBILITY.md).
            $table->string('dates_label')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('seasons')->whereNull('dates_label')->update(['dates_label' => '']);

        Schema::table('seasons', function (Blueprint $table): void {
            $table->string('dates_label')->nullable(false)->change();
            $table->dropColumn('periods');
        });
    }
};
