<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * „Wyposażenie kempingowe na start” brzmiało tak, jakby później trzeba było je oddać. Podmieniamy tylko pierwotne zdanie,
 * a `updated_at` zostaje, bo mówi, czy ktoś zmieniał stronę w panelu.
 */
return new class extends Migration
{
    private const string OLD = 'ubezpieczenie i wyposażenie kempingowe na start';

    private const string NEW = 'ubezpieczenie i wyposażenie kempingowe na cały wyjazd';

    public function up(): void
    {
        $this->replace(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->replace(self::NEW, self::OLD);
    }

    private function replace(string $old, string $new): void
    {
        $content = json_decode((string) DB::table('pages')->where('key', 'home')->value('content'), associative: true, flags: JSON_THROW_ON_ERROR);

        if (isset($content['pricing_included'])) {
            $content['pricing_included'] = str_replace($old, $new, $content['pricing_included']);
            DB::table('pages')->where('key', 'home')->update(['content' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]);
        }
    }
};
