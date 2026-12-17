<?php

declare(strict_types=1);

use App\Models\Camper;
use App\Models\CompanySettings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Routing\Events\RouteMatched;
use Illuminate\Support\Facades\Event;
use Pest\Browser\Api\AwaitableWebpage;
use Pest\Browser\Api\PendingAwaitablePage;
use Pest\Browser\Api\Webpage;

beforeEach(function () {
    config(['pwa.service_worker' => true]);
    $this->seed(DatabaseSeeder::class);
    CompanySettings::current()->update(['phone' => '+48 600 100 200', 'emergency_phone' => '+48 600 999 999', 'pickup_address' => 'ul. Przykładowa 1, Kamieniec Wrocławski']);
});

/** Czeka, aż przeglądarka zapamięta podane adresy. Zapis idzie w tle, już po wczytaniu strony. */
function waitForSaved(AwaitableWebpage|PendingAwaitablePage|Webpage $page, string ...$paths): void
{
    $missing = $page->script('(async () => {
        const wanted = '.json_encode($paths).';
        for (let attempt = 0; attempt < 100; attempt++) {
            const saved = await Promise.all(wanted.map((path) => caches.match(path, { ignoreVary: true })));
            if (saved.every(Boolean)) { return []; }
            await new Promise((resolve) => setTimeout(resolve, 100));
        }
        return Promise.all(wanted.map(async (path) => (await caches.match(path)) ? null : path)).then((list) => list.filter(Boolean));
    })()');

    expect($missing)->toBe([]);
}

/** @return list<string> ścieżki wszystkiego, co jest w pamięci */
function savedPaths(AwaitableWebpage|PendingAwaitablePage|Webpage $page): array
{
    return $page->script('(async () => (await Promise.all((await caches.keys()).map(async (name) => (await (await caches.open(name)).keys()).map(({ url }) => new URL(url).pathname)))).flat())()');
}

it('s13-3, s12-3: po jednej wizycie Księga i kontakt działają bez sieci, choć klient ich nie otwierał', function () {
    $page = visit('/cennik')->resize(390, 844)->assertSee('Cennik');
    waitForSaved($page, '/offline', '/ksiega-pokladowa', '/kontakt');

    $page->offline()->navigate('/ksiega-pokladowa')->assertSee('Rozdziały')->assertSee('+48 600 999 999')
        ->navigate('/kontakt')->assertSee('+48 600 100 200')->assertSee('ul. Przykładowa 1');

    // Style i krój pisma też są z pamięci.
    expect($page->script('getComputedStyle(document.body).backgroundColor'))->toBe('rgb(246, 241, 234)')
        ->and($page->script('document.fonts.ready.then(() => [...document.fonts].some(({ weight, status }) => weight === "400" && status === "loaded"))'))->toBeTrue()
        ->and($page->script('[...document.images].filter((image) => image.complete && image.naturalWidth === 0).map((image) => image.src)'))->toBe([]);
    $page->online();
});

it('odwiedzona strona otwiera się bez sieci, a nieodwiedzona pokazuje stronę offline', function (string $path, string $text) {
    $page = visit($path)->resize(390, 844)->assertSee($text);
    waitForSaved($page, $path, '/offline');

    $page->offline()->navigate($path)->assertSee($text)->assertDontSee('Jesteś offline')
        ->navigate($path === '/faq' ? '/cennik' : '/faq')->assertSee('Jesteś offline')->assertSee('+48 600 100 200')->assertSee('+48 600 999 999');
    $page->online();
})->with([
    's01-7' => ['/', 'Nasze kampery'],
    's02-7' => ['/kampery/baron-573', 'Parametry techniczne'],
    's06-6' => ['/kampery', 'Nasze kampery'],
    's08-3' => ['/jak-to-dziala', 'Jak to działa'],
    's09-6' => ['/cennik', 'Kaucja'],
    's10-5' => ['/faq', 'Kaucja'],
    's11-3' => ['/o-nas', 'O nas'],
]);

it('strony zapamiętują się także przy zwykłym przechodzeniu, a zdjęcia z nich zostają', function () {
    $page = visit('/');
    waitForSaved($page, '/offline');

    $page->navigate('/kampery/baron-65')->assertSee('Parametry techniczne');
    waitForSaved($page, '/kampery/baron-65', '/storage/campers/baron65-zewnatrz.svg');

    $page->offline()->navigate('/kampery/baron-65')->assertSee('Parametry techniczne');
    expect($page->script('document.querySelector("main img").naturalWidth'))->toBeGreaterThan(0);
    $page->online();
});

it('s04-7, s05-7: zapytanie, potwierdzenie i porównanie bez sieci to strona offline, także po wcześniejszym otwarciu', function (string $path, bool $aboutInquiry) {
    $page = visit('/');
    waitForSaved($page, '/offline');
    $page->navigate('/zapytanie')->assertSee('Zapytanie')->navigate('/kampery/porownaj?modele=baron-573,baron-65')->assertSee('Pokaż tylko różnice');

    $page->offline()->navigate($path)->assertSee('Jesteś offline');
    $aboutInquiry ? $page->assertSee('Zapytanie wyślesz, gdy wróci sieć') : $page->assertDontSee('Zapytanie wyślesz');
    $page->online();
})->with([['/zapytanie', true], ['/zapytanie/wyslano', false], ['/kampery/porownaj?modele=baron-573,baron-65', false]]);

it('s16-2: „Spróbuj ponownie” mówi o braku sieci, a po jej powrocie otwiera stronę, na którą klient chciał wejść', function () {
    $page = visit('/');
    waitForSaved($page, '/offline');

    $page->offline()->navigate('/zapytanie?osoby=4')->assertSee('Jesteś offline')
        ->click('Spróbuj ponownie')->assertSee('Nadal brak sieci.');
    $page->online()->click('Spróbuj ponownie')->assertSee('Wyślij zapytanie');

    expect($page->url())->toEndWith('/zapytanie?osoby=4');
});

it('panel, formularz i adresy z parametrami nie trafiają do pamięci', function () {
    $page = visit('/');
    waitForSaved($page, '/offline');
    foreach (['/admin/login', '/zapytanie?od=2027-07-01&osoby=4', '/kampery/porownaj?modele=baron-573', '/nie-ma-takiej', '/cennik?utm_source=test'] as $path) {
        $page->navigate($path);
    }
    waitForSaved($page, '/cennik');

    $saved = savedPaths($page);
    $withQuery = $page->script('(async () => (await Promise.all((await caches.keys()).map(async (name) => (await (await caches.open(name)).keys()).map(({ url }) => new URL(url))))).flat().filter(({ pathname, search }) => search && !pathname.endsWith(".js")).length)()');

    // Strona z adresu z parametrami jest pobrana od nowa bez nich, a nie zapisana pod krótszym adresem.
    expect($page->script('caches.match("/cennik").then((saved) => new URL(saved.url).search)'))->toBe('');

    // Zdjęcie oglądane w panelu też nie trafia do pamięci, a to samo zdjęcie na stronie trafia.
    $page->script('fetch("/storage/campers/baron65-rzut.svg", { referrer: "/admin/login" })');
    $page->script('fetch("/storage/campers/baron573-rzut.svg")');
    waitForSaved($page, '/storage/campers/baron573-rzut.svg');
    expect(savedPaths($page))->not->toContain('/storage/campers/baron65-rzut.svg');

    expect(array_filter($saved, fn (string $path): bool => preg_match('#^/(admin|zapytanie|kampery/porownaj|nie-ma|filament|js|css)#', $path) === 1))->toBe([])
        ->and($withQuery)->toBe(0);
});

it('w panelu skrypt się nie wtrąca: bez sieci widać zwykły błąd przeglądarki', function () {
    $page = visit('/');
    waitForSaved($page, '/offline');

    expect(fn () => $page->offline()->navigate('/admin/login'))->toThrow(Exception::class, 'ERR_INTERNET_DISCONNECTED');
    $page->online();
});

it('strony pobierane w tle idą bez ciasteczek, więc nie ma w nich sesji klienta', function () {
    $cookies = [];
    Event::listen(RequestHandled::class, function (RequestHandled $event) use (&$cookies): void {
        $cookies[$event->request->getPathInfo()][] = $event->request->cookies->count();
    });

    $page = visit('/kampery/baron-573')->assertSee('Parametry techniczne');
    waitForSaved($page, '/kampery/baron-573', '/kontakt', '/ksiega-pokladowa', '/offline');

    expect($cookies['/kampery/baron-573'])->toBe([0, 0])
        ->and($cookies['/kontakt'])->toBe([0])
        ->and($cookies['/ksiega-pokladowa'])->toBe([0]);

    // Zwykłe wejście ma sesję, więc pomiar działa.
    $page->navigate('/cennik')->assertSee('Cennik');
    expect($cookies['/cennik'][0])->toBeGreaterThan(0);
});

it('z siecią klient widzi świeżą stronę, a zdjęty kamper znika z pamięci', function () {
    $page = visit('/kampery/baron-65')->assertSee('Elnagh Baron 65');
    waitForSaved($page, '/kampery/baron-65', '/offline');

    Camper::query()->where('slug', 'baron-65')->update(['model_name' => 'Baron po zmianie']);
    $page->navigate('/kampery/baron-65')->assertSee('Elnagh Baron po zmianie');

    Camper::query()->where('slug', 'baron-65')->delete();
    $page->navigate('/kampery/baron-65')->assertSee('Nie ma takiej strony');
    $page->offline()->navigate('/kampery/baron-65')->assertSee('Jesteś offline');
    $page->online();
});

it('gdy serwer ma awarię albo nie odpowiada, klient widzi zapamiętaną stronę', function (string $trouble) {
    $broken = false;
    Event::listen(RouteMatched::class, function () use (&$broken, $trouble): void {
        if ($broken) {
            $trouble === 'błąd 503' ? abort(503) : sleep(7);
        }
    });

    $page = visit('/kampery/baron-65')->assertSee('Elnagh Baron 65');
    waitForSaved($page, '/kampery/baron-65', '/offline');
    Camper::query()->where('slug', 'baron-65')->update(['model_name' => 'Baron po zmianie']);

    $broken = true;
    $page->navigate('/kampery/baron-65')->assertSee('Elnagh Baron 65')->assertDontSee('Jesteś offline');
    $broken = false;
})->with(['błąd 503', 'cisza przez 7 sekund']);

it('po wdrożeniu nowej wersji zapamiętane strony są pobrane od nowa, a stara pamięć znika', function () {
    config(['pwa.service_worker' => false]);
    $page = visit('/cennik')->assertSee('Cennik');
    $page->script('(async () => {
        const old = await caches.open("eracampera-strony-poprzednia");
        await old.put("/cennik", new Response("stara strona", { headers: { "Content-Type": "text/html" } }));
        await old.put("/zapytanie", new Response("nie ma prawa tu być", { headers: { "Content-Type": "text/html" } }));
    })()');

    config(['pwa.service_worker' => true]);
    $page->navigate('/faq');
    $page->script('(async () => { for (let i = 0; i < 100 && (await caches.has("eracampera-strony-poprzednia")); i++) { await new Promise((resolve) => setTimeout(resolve, 100)); } })()');

    expect(savedPaths($page))->toContain('/cennik')->not->toContain('/zapytanie');
    $page->offline()->navigate('/cennik')->assertSee('Kaucja')->assertDontSee('stara strona');
    $page->online();
});

it('Księga i kontakt odświeżają się w tle, gdy klient ogląda inne strony', function () {
    $page = visit('/kampery/baron-573')->assertSee('Parametry techniczne');
    waitForSaved($page, '/kontakt', '/offline');

    // Zapis sprzed dwóch godzin.
    $page->script('(async () => {
        const name = (await caches.keys()).find((cache) => cache.startsWith("eracampera-strony-"));
        const cache = await caches.open(name);
        const saved = await cache.match("/kontakt");
        const headers = new Headers(saved.headers);
        headers.set("Date", new Date(Date.now() - 2 * 60 * 60 * 1000).toUTCString());
        await cache.put("/kontakt", new Response(await saved.text(), { headers }));
    })()');
    CompanySettings::current()->update(['phone' => '+48 611 222 333']);

    $page->navigate('/cennik')->assertSee('Cennik');
    $fresh = $page->script('(async () => {
        for (let attempt = 0; attempt < 100; attempt++) {
            if ((await (await caches.match("/kontakt")).text()).includes("+48 611 222 333")) { return true; }
            await new Promise((resolve) => setTimeout(resolve, 100));
        }
        return false;
    })()');

    expect($fresh)->toBeTrue();
    $page->offline()->navigate('/kontakt')->assertSee('+48 611 222 333');
    $page->online();
});

it('świeży zapis Księgi nie jest pobierany drugi raz', function () {
    $downloads = 0;
    Event::listen(RequestHandled::class, function (RequestHandled $event) use (&$downloads): void {
        $downloads += $event->request->getPathInfo() === '/kontakt' ? 1 : 0;
    });

    $page = visit('/cennik');
    waitForSaved($page, '/kontakt');
    $page->navigate('/faq')->assertSee('Kaucja')->navigate('/o-nas')->assertSee('O nas');

    expect($downloads)->toBe(1);
});

it('wyłącznik wyrejestrowuje skrypt i czyści pamięć', function () {
    $page = visit('/cennik');
    waitForSaved($page, '/offline', '/cennik');

    config(['pwa.service_worker' => false]);
    // Pamięć założona od nowa przez zapis, który trwał w chwili wyłączenia.
    $page->script('caches.open("eracampera-strony-po-wylaczeniu")');
    $page->navigate('/faq')->assertSee('Kaucja');

    $left = $page->script('(async () => {
        for (let attempt = 0; attempt < 50; attempt++) {
            if (!(await navigator.serviceWorker.getRegistration()) && (await caches.keys()).length === 0) { return 0; }
            await new Promise((resolve) => setTimeout(resolve, 100));
        }
        return (await caches.keys()).length + 1;
    })()');

    expect($left)->toBe(0);
});

it('s00-1: strona offline nie przewija się w bok, konsola jest czysta', function (int $width) {
    $page = visit('/offline')->resize($width, 900)->assertSee('Jesteś offline')->assertNoSmoke();

    expect($page->script('document.documentElement.scrollWidth'))->toBeLessThanOrEqual($width);
})->with([320, 360, 390, 1440]);
