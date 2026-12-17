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
            $table->string('vanyard_status', 20)->default('pending');
            $table->unsignedSmallInteger('vanyard_attempts')->default(0);
            $table->timestamp('vanyard_attempted_at')->nullable();
            $table->unsignedSmallInteger('vanyard_code')->nullable();
            $table->string('vanyard_message', 500)->nullable();
            $table->string('vanyard_id', 100)->nullable();
            // Tekst, a nie jsonb, żeby zachować dokładnie to, co poszło.
            $table->text('vanyard_payload')->nullable();
            $table->boolean('is_test')->default(false);
            $table->uuid('corrected_ref')->nullable();
        });

        // Wcześniejsze zapytania nie mają zadania w kolejce, więc same by się nie wysłały.
        DB::table('inquiries')->update([
            'vanyard_status' => 'failed',
            'vanyard_message' => 'Zapisane przed uruchomieniem wysyłki.',
        ]);
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table): void {
            $table->dropColumn([
                'vanyard_status', 'vanyard_attempts', 'vanyard_attempted_at', 'vanyard_code', 'vanyard_message',
                'vanyard_id', 'vanyard_payload', 'is_test', 'corrected_ref',
            ]);
        });
    }
};
