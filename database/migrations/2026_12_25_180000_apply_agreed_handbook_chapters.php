<?php

declare(strict_types=1);

use Database\Seeders\HandbookChapterSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Księga Pokładowa w brzmieniu ustalonym 2026-12-14. Wymieniamy ją w całości i tylko wtedy, gdy nikt nie zmienił
 * w panelu żadnego rozdziału. Adresy dotychczasowych rozdziałów zostają.
 */
return new class extends Migration
{
    public function up(): void
    {
        $chapters = DB::table('handbook_chapters');

        if ($chapters->exists() && $chapters->clone()->whereColumn('updated_at', '!=', 'created_at')->doesntExist()) {
            $chapters->delete();
            new HandbookChapterSeeder()->run();
        }
    }

    /** Celowo puste: poprzednie teksty opisywały urządzenia, których nikt nie potwierdził w naszych autach. */
    public function down(): void {}
};
