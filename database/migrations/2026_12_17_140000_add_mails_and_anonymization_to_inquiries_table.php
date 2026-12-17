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
        Schema::table('inquiries', function (Blueprint $table): void {
            $table->string('name', 200)->nullable()->change();
            $table->timestamp('mails_started_at')->nullable();
            $table->timestamp('anonymized_at')->nullable();
        });
    }

    public function down(): void
    {
        DB::table('inquiries')->whereNull('name')->update(['name' => '']);

        Schema::table('inquiries', function (Blueprint $table): void {
            $table->string('name', 200)->nullable(false)->change();
            $table->dropColumn(['mails_started_at', 'anonymized_at']);
        });
    }
};
