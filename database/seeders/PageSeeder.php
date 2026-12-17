<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PageKey;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Obrazki zastępcze strony głównej, bo zdjęcia z prototypu nie mają potwierdzonej licencji. Teksty wpisuje migracja.
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        $page = Page::for(PageKey::Home);

        // Zapis w panelu ustawia datę zmiany. Wpisanych danych nie nadpisujemy.
        if ($page->updated_at !== null) {
            return;
        }

        $page->update(['content' => [
            ...$page->content,
            'hero_photo' => $this->photo('kadr-hero', 'Biały kamper jedzie krętą drogą przez górskie łąki o zachodzie słońca, w tle pasma gór', 2004, 785),
            'steps_photo' => $this->photo('kadr-kamper-jezioro', 'Kamper z rozłożoną markizą nad turkusowym jeziorem w górach, przed nim stolik i krzesełka', 1672, 941),
            'first_photo' => $this->photo('kadr-sniadanie', 'Śniadanie na drewnianym stoliku przy otwartych drzwiach kampera, w wazonie lawenda', 505, 508),
            'final_photo' => $this->photo('kadr-dzieci-zachod', 'Czworo dzieci stoi na szutrowej drodze przy kamperze i patrzy na zachód słońca nad polami', 1088, 1445),
        ]]);
    }

    /**
     * @return array{path: string, alt: string, width: int, height: int}
     */
    private function photo(string $name, string $alt, int $width, int $height): array
    {
        $path = Page::PHOTO_DIRECTORY."/{$name}.svg";

        Storage::disk(Page::PHOTO_DISK)->put($path, File::get(base_path("prototypes/makiety/foto/{$name}.svg")));

        return ['path' => $path, 'alt' => $alt, 'width' => $width, 'height' => $height];
    }
}
