<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\BodyType;
use App\Enums\Gearbox;
use App\Enums\LicenceCategory;
use App\Enums\PublicationStatus;
use App\Models\Camper;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Dwa modele z prototypu. Danych „do potwierdzenia” bez podanej wartości nie wpisujemy, a zamiast zdjęć
 * są obrazki zastępcze, bo prawdziwe nie mają potwierdzonej licencji.
 */
class CamperSeeder extends Seeder
{
    public function run(): void
    {
        $baron65 = $this->createOnce('baron-65', fn (): array => [
            'model_name' => 'Baron 65',
            'body_type' => BodyType::Alcove,
            'units_count' => 1,
            'position' => 2,
            'main_photo' => $this->photo('baron65-zewnatrz', 'Kamper Elnagh Baron 65 (alkowa) z zewnątrz, na placu', 1005, 731),
            'gallery' => [
                $this->photo('baron65-dinetka', 'Dinetka ze stołem, w głębi fotele kabiny i drabinka do łóżka nad kabiną', 1536, 1024),
                $this->photo('baron65-alkowa', 'Podwójne łóżko w alkowie nad kabiną, pod nim fotele kierowcy i pasażera', 1536, 1024),
                $this->photo('baron65-kuchnia', 'Kuchnia ze zlewem, dwupalnikową płytą i wysuwanymi szufladami', 1536, 1024),
                $this->photo('baron65-lazienka', 'Łazienka widziana z góry: umywalka, toaleta i brodzik prysznica', 1536, 1024),
                $this->photo('baron65-lozka-tyl', 'Dwa pojedyncze łóżka z tyłu kampera, między nimi szafka', 1536, 1024),
            ],
            'floor_plan' => $this->photo('baron65-rzut', 'Rzut Elnagh Baron 65, przód z lewej: łóżko w alkowie nad kabiną, dinetka, pośrodku łazienka i kuchnia, z tyłu dwa pojedyncze łóżka', 765, 300),
            'seats' => 5,
            'sleeps' => 5,
            'length_cm' => 699,
            'best_for' => ['rodzina', 'dwie pary'],
            'beds_summary' => 'Dwa pojedyncze łóżka z tyłu, podwójne łóżko nad kabiną i łóżko z rozkładanej dinetki.',
            'highlights' => ['łazienka', 'kuchnia', 'markiza', 'bagażnik rowerowy'],
            'living_area' => '<p>stół z dinetką · <strong>dinetka rozkłada się w łóżko</strong></p>',
            'above_cab' => '<p><strong>łóżko podwójne</strong> w alkowie</p>',
            'rear' => '<p><strong>2 łóżka pojedyncze</strong> · pod spodem garaż</p>',
            'equipment_inside' => ['ogrzewanie', 'naczynia, sztućce, garnki i patelnie', 'pokrowce na materace', 'chemia i papier do toalety, płyn do naczyń, worki na śmieci'],
            'equipment_outside' => ['markiza', 'stolik i krzesła kempingowe', 'bagażnik rowerowy', 'kabel 230 V i wąż do wody na kemping', 'kliny poziomujące'],
            'engine' => 'Fiat Ducato 2.2, 140 KM',
            'power_supply' => 'gniazdka 230 V (na kempingu)',
            'storage_space' => 'garaż pod tylnymi łóżkami',
            'specs_note' => 'Parametry poglądowe, do potwierdzenia z dokumentów auta.',
        ]);

        $this->createOnce('baron-573', fn (): array => [
            'model_name' => 'Baron 573',
            'body_type' => BodyType::SemiIntegrated,
            'units_count' => 2,
            'position' => 1,
            'main_photo' => $this->photo('baron573-zewnatrz', 'Kamper Elnagh Baron na postoju na łące', 1600, 521),
            'gallery' => [
                $this->photo('baron573-dinetka', 'Dinetka ze stołem przy obróconych fotelach kabiny, w głębi kuchnia', 960, 525),
                $this->photo('baron573-lozko-opuszczane', 'Podwójne łóżko opuszczane nad częścią dzienną', 960, 525),
                $this->photo('baron573-kabina-stolik', 'Obrócone fotele kabiny i stolik dinetki nakryty do posiłku', 960, 525),
                $this->photo('baron573-salon', 'Część dzienna z kanapą, w głębi przejście do tyłu kampera i drzwi łazienki', 960, 525),
                $this->photo('baron573-lozka-tyl', 'Dwa pojedyncze łóżka z tyłu kampera, między nimi przejście do kabiny', 960, 525),
            ],
            'floor_plan' => $this->photo('baron573-rzut', 'Rzut Elnagh Baron 573, przód z lewej: kabina, dinetka, kuchnia i łazienka, z tyłu dwa pojedyncze łóżka', 475, 250),
            'seats' => 4,
            'sleeps' => 4,
            'length_cm' => 741,
            'gearbox' => Gearbox::Automatic,
            'best_for' => ['rodzina z dziećmi', 'dwie pary', 'para, która lubi przestrzeń'],
            'beds_summary' => 'Dwa pojedyncze łóżka z tyłu i podwójne łóżko opuszczane nad częścią dzienną.',
            'highlights' => ['łazienka z osobnym prysznicem', 'kuchnia', 'markiza', 'bagażnik rowerowy'],
            'alternative_question' => 'Potrzebujesz 5 miejsc?',
            'alternative_id' => $baron65->id,
            'living_area' => '<p><strong>fotele kierowcy i pasażera obracane do stołu</strong> · stół z ławką, przy którym usiądą wszyscy</p>',
            'above_living_area' => '<p><strong>łóżko podwójne</strong> 123 × 190 cm, opuszczane elektrycznie</p>',
            'kitchen' => '<p>płyta dwupalnikowa · piekarnik · lodówka 137 l</p>',
            'bathroom' => '<p>toaleta · <strong>osobna kabina prysznicowa</strong></p>',
            'rear' => '<p><strong>2 łóżka pojedyncze</strong> 80 × 200 cm, łączone w <strong>jedno duże łóżko dla 3 osób</strong> · pod spodem duży garaż</p>',
            'equipment_inside' => ['klimatyzacja w kabinie i w części mieszkalnej', 'ogrzewanie', 'garnki, zastawa stołowa i sztućce', 'pokrowce na materace', 'chemia do toalety'],
            'equipment_outside' => ['markiza', 'stolik i krzesła kempingowe', 'prysznic zewnętrzny', 'gniazdo gazu (np. do grilla gazowego)', 'bagażnik rowerowy', 'kabel 230 V i wąż do wody na kemping'],
            'engine' => 'Fiat Ducato, 140 KM',
            'heating' => 'Truma Combi 6E',
            'water_tank_l' => 100,
            'windows' => 'boczne i dachowe, z roletami i moskitierami',
            'power_supply' => 'gniazdka 230 V (na kempingu), ładowarki USB',
            'storage_space' => 'szafki, szuflady, garaż 115 × 95 cm',
            'specs_note' => 'Parametry poglądowe według danych producenta, do potwierdzenia.',
        ]);
    }

    /**
     * Kampera, który jest już w bazie, nie nadpisujemy.
     *
     * @param  callable(): array<string, mixed>  $data
     */
    private function createOnce(string $slug, callable $data): Camper
    {
        return Camper::query()->firstWhere('class_key', $slug) ?? Camper::query()->create([
            'brand' => 'Elnagh',
            'slug' => $slug,
            'class_key' => $slug,
            'status' => PublicationStatus::Published,
            'photos_are_illustrative' => true,
            'licence_category' => LicenceCategory::B,
            'gross_weight_kg' => 3500,
            ...$data(),
        ]);
    }

    /**
     * @return array{path: string, alt: string, width: int, height: int}
     */
    private function photo(string $name, string $alt, int $width, int $height): array
    {
        $path = Camper::PHOTO_DIRECTORY."/{$name}.svg";

        Storage::disk(Camper::PHOTO_DISK)->put($path, File::get(base_path("prototypes/makiety/foto/{$name}.svg")));

        return ['path' => $path, 'alt' => $alt, 'width' => $width, 'height' => $height];
    }
}
