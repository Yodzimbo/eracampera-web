# Tokeny EraCampera (S2.4)

14.12.2026. Kolory K2 potwierdziła graficzka (D67). Przyjęte przez właściciela (D68–D70). Kod: `docs/design/tokens.css` (Tailwind v4, sprawdzony renderem w Chromium przy 390 i 1440 px: każda klasa daje wartość z tabeli).

**Pochodzenie:** każdy token wywodzi się z decyzji (D…) albo z sekcji `zasady-strony.md` (§…). Wartości wzięte z wybranego kierunku wyglądu K2.

Jeden motyw: jasny (`color-scheme: light`). Ciemnego motywu nie ma.

## Tabela tokenów

### Warstwa 1: surowe wartości (tylko w `tokens.css`, nie tworzą klas)

| Token | Wartość | Uwagi |
|---|---|---|
| `krem-50` | `#FBF8F4` | |
| `krem-100` | `#F6F1EA` | |
| `krem-200` | `#EFE7DD` | krem z logo |
| `krem-300` | `#DDD0BF` | |
| `orzech-400` | `#8E7766` | |
| `orzech-600` | `#6A5444` | |
| `orzech-900` | `#2B1F17` | |
| `rdza-600` | `#A85712` | rdza z logo |
| `rdza-700` | `#8F470E` | |
| `czerwien-700` | `#A2321F` | |
| `zielen-700` | `#2F6B3A` | D69 |
| `ochra-700` | `#7A4E00` | D69 |
| `bialy` | `#FFFFFF` | |

### Warstwa 2: znaczenia

| Token | Wartość | Pochodzenie | Gdzie używać | Gdzie nie używać |
|---|---|---|---|---|
| `surface` | `krem-100` | §4, D67 | tło całej treści i nagłówka, pas „Cena i termin” (D61) | |
| `surface-alt` | `krem-200` | D36, D69 | stopka; tło komunikatu informacyjnego; rysunek na stronie 404 (#7) | pasy w środku strony (§4) |
| `surface-raised` | `krem-50` | §4 | karty do działania (zapytanie, cena, rzut), pola formularza | zwykłe sekcje treści |
| `ink` | `orzech-900` | D67 | cały tekst, ikony, zaznaczony checkbox | |
| `ink-muted` | `orzech-600` | §2 | drobny tekst pomocniczy: przypisy, metadane, nadtytuły, podpisy zdjęć | tytuły, wartości w `key-facts`, ceny |
| `ink-brand` | `rdza-700` | D70 | nazwa „Era Campera” przy logo (nagłówek, stopka), tekst w rdzy | zwykłe linki (te są w `ink` z rdzawym podkreśleniem) |
| `action` | `rdza-600` | D35 | **tylko** przycisk wysłania zapytania („Sprawdź wolny termin”, „Wyślij zapytanie”, „Zapytaj o ten kamper”); podkreślenie `tlink`; linia osi kroków; kropkowane podkreślenie placeholderów; rysunek na stronie 404 (#7) | inne przyciski, tła sekcji, tekst |
| `action-hover` | `rdza-700` | D35 | najechanie na przycisk zapytania | |
| `on-action` | `bialy` | D35 | tekst na `action` | |
| `action-secondary` | `orzech-900` | D35 | ciemny przycisk „Zobacz …” (`btn-dark`) | wysłanie zapytania |
| `action-secondary-hover` | `orzech-900` 84% + biel | D35 | najechanie na `btn-dark` | |
| `on-action-secondary` | `krem-100` | D35 | tekst i strzałka na `btn-dark` | |
| `line` | `krem-300` | §4 | obrys kart i podziały wewnątrz kart (kafel kampera), linie menu, pasek porównania | wiersze list i tabel poza kartą (2026-12-18), obrys pól i kontrolek (za słaby kontrast), podział sekcji |
| `line-strong` | `orzech-400` | §4 | obrys pól, checkboxów, przycisku menu; linie między wierszami list i tabel (`list-row`, 2026-12-18); podkreślenie `qlink` | obrys kart, podział sekcji |
| `focus` | `orzech-900` | | obrys fokusu 2 px, odsunięty 3 px | |
| `danger` | `czerwien-700` | D69 | błąd pola (obrys 2 px + komunikat), komunikat błędu wysyłki | dekoracja; samo podkreślenie kolorem bez tekstu |
| `success` | `zielen-700` | D69 | „Zapytanie wysłane”, potwierdzenia | dekoracja |
| `warning` | `ochra-700` | D69 | brak sieci, Vanyard niedostępny, ostrzeżenia w regulaminie (DS-15) | |
| `font-display`, `font-body` | Albert Sans | §2 | wszystko | inne kroje |
| `tracking-display` | `-0.03em` | §2 | nagłówki `text-h2`, `text-display`, hasło hero | treść |
| `text-h2` | 32 → 42 px, l-h 1,12 | D32 | tytuły sekcji, zdanie wstępu, ceny sezonów (waga 300) | |
| `text-body` | 18 → 20 px, l-h 1,6 | D32 | treść, tytuły kart i kroków (pogrubione), pola, przyciski, menu na telefonie (D70) | |
| `text-small` | 15 → 16 px, l-h 1,5 | D32, D34 | etykiety, przypisy, podpisy, okruszki, „Krok 1”, nadtytuły | treść dłuższa niż jedno zdanie |
| `text-display` | 40 → 112 px, l-h 0,98 | §2 | marka w hero, H1 karty kampera | sekcje treści |
| `text-tagline` | 28 → 56 px, l-h 1,15 | D70 | hasło hero „Twój wyjazd zaczyna się tutaj.” | inne miejsca |
| `text-brand-name` | 15 → 22 px, l-h 1,2 | D70 | nazwa „Era Campera” obok logo w nagłówku; poniżej 360 px ukryta wizualnie (zostaje znak logo i tekst dla czytnika, D73) | stopka |
| `text-brand-footer` | 24 px, l-h 1,2 | D73 | nazwa „Era Campera” obok logo w stopce | nagłówek |
| `radius-sm` | 2 px | E1/K2 | przyciski, pola, checkboxy, znaczniki | karty |
| `radius-lg` | 6 px | §4 | karty do działania | przyciski |
| `ease-soft` | `cubic-bezier(.2,.7,.2,1)` | E1 | wejście sekcji, przybliżenie hero | |

Usunięte z K2 (D70): `accent` (kopia `action`; `border-accent` i `.ph` przechodzą na `action`), `text-h3` (nieużywany), `text-lead` (tylko menu na telefonie, teraz `text-body`).

### Odstępy i układ (zmienne CSS w `tokens.css`)

Skala Tailwinda (4 px): 4, 8, 12, 16, 20, 24, 28, 32, 40, 48, 56, 72. Przypisanie do relacji:

| Token / relacja | Telefon | Desktop | Pochodzenie |
|---|---|---|---|
| w grupie (etykieta → pole, wiersze listy) | 4–8 px | 4–8 px | K2 (`mt-1`, `mt-2`, `gap-2`) |
| między elementami bloku (karty w siatce, kroki) | 12–16 px | 16–28 px | K2 (`gap-3`, `gap-4`, `gap-y-7`) |
| `space-title`: tytuł → opis | 16 px | 16 px | §3 |
| `space-content`: opis → treść sekcji | 40 px | 56 px | §3 |
| `space-panel`: wnętrze karty | 20 px (28 od 640 px) | 36 px | K2 (`p-5 sm:p-7 lg:p-9`) |
| `space-section`: między treścią sekcji | 48 px | 72 px | D31, D33 |
| `space-row`: góra i dół wiersza listy z linią (`list-row`) | 12 px | 20 px | cennik (zasady najmu), 2026-12-18 |
| `gutter`: margines strony | 20 px | 48 px | K2 `.wrap` |
| `content-max`: szerokość treści | 1240 px | 1240 px | K2 `.wrap` |
| `header-h`: wysokość nagłówka | 56 px | 72 px | K2 |
| `tap-min`: najmniejszy cel dotyku | 44 px | 44 px | WCAG 2.5.8 |

Ruch: `duration-hover` 200 ms (przesunięcie strzałki, podkreślenie), `duration-reveal` 900 ms (wejście sekcji), przybliżenie hero 2,8 s. Cały ruch tylko bez `prefers-reduced-motion`; bez JS treść jest widoczna.

### Warstwa 3: komponenty

| Token | Wartość | Komponent |
|---|---|---|
| `btn-min-h` | 48 px | `btn` (zapytanie) |
| `btn-lg-min-h` | 56 px | `btn-dark btn-lg` („Zobacz …”) |
| `btn-sm-min-h` | 44 px | `btn-sm` (przycisk w nagłówku i w ciasnej tabeli, np. porównanie kamperów) |
| `field-min-h` | 44 px | `field` |
| `link-underline` / `link-underline-offset` | 2 px / 6 px | `tlink` (D64) |
| `link-quiet-underline-offset` | 4 px | `qlink` (okruszki, stopka, spisy), 2026-12-18 |

## Pary kolorów i kontrast

Próg: tekst 4,5:1, duży tekst i elementy interfejsu 3:1. Liczone wzorem WCAG 2.

| Tekst / element | Tło | Kontrast | Wynik |
|---|---|---|---|
| `ink` | `surface` / `surface-alt` / `surface-raised` | 14,25 / 13,08 / 15,13 | OK |
| `ink-muted` | `surface` / `surface-alt` / `surface-raised` | 6,30 / 5,78 / 6,69 | OK |
| `ink-brand` | `surface` / `surface-alt` / `surface-raised` | 6,08 / 5,57 / 6,45 | OK |
| `on-action` | `action` / `action-hover` | 5,20 / 6,83 | OK |
| `on-action-secondary` | `action-secondary` / hover | 14,25 / 8,58 | OK |
| `danger` | `surface` / `surface-alt` / `surface-raised` | 6,20 / 5,69 / 6,58 | OK |
| `success` | `surface` / `surface-alt` / `surface-raised` | 5,69 / 5,22 / 6,04 | OK |
| `warning` | `surface` / `surface-alt` / `surface-raised` | 6,41 / 5,88 / 6,80 | OK |
| `action` jako element UI (podkreślenie, oś kroków) | `surface` | 4,63 | OK (próg 3) |
| `line-strong` (obrys pola) | `surface` / `surface-raised` | 3,75 / 3,98 | OK (próg 3) |
| `focus` (obrys) | `surface` | 14,25 | OK |
| `line` | `surface` | 1,35 | **tylko ozdobnie**: nie wolno nim obrysowywać kontrolek |
| hero: tytuł na zdjęciu | zdjęcie | min. 4,4:1 (pomiar K2 13.12) | mierzyć przy każdej zmianie zdjęcia |

Ryzyko: `danger` (`#A2321F`) i `action` (`#A85712`) mają bliski odcień. Błąd zawsze ma ikonę i tekst, a pole błędne obrys 2 px; sam kolor nie wystarcza (WCAG 1.4.1).

## Decyzje, które nie są tokenami

Zasady (pełne w `zasady-strony.md`):
- Rdzawy pełny przycisk tylko dla zapytania; ciemny dla „Zobacz …”; reszta to `tlink` (D35, D64). `btn-outline` nie służy do ważnych akcji.
- Jedno tło treści, `surface-alt` tylko w stopce, komunikacie informacyjnym i rysunku na stronie 404; sekcje dzieli odstęp, nie linia ani tło (§4, D36, D61).
- 3 rozmiary w treści, hierarchię robi waga i kolor (D32–D34). Minimum 15 px.
- Tytuły nie leżą na zdjęciach, poza hero (§5).
- Komunikat stanu (D73, przyjęte po etapie 1 S4.1) = ikona + tytuł pogrubiony + tekst; informacja na `surface-alt` z `ink`, ostrzeżenie, błąd i sukces kolorem tylko w ikonie i lewej krawędzi 4 px, tekst w `ink` (D69, DS-01).
- Na telefonie ważne przyciski na całą szerokość; listy, które rosną, przewijane w bok (§6, D48).

Cechy komponentów:
- Wzór komunikatów (D73): błąd i brak sieci = ramka z ikoną i lewą krawędzią 4 px w kolorze stanu, tekst w `ink`; podpowiedź = pole `surface-alt` z ikoną „i”; „Co dalej” na potwierdzeniu = oś kroków jak „Cztery kroki” z ikoną sukcesu w `success` (DS-01, DS-04).
- `btn`, `btn-dark` (strzałka przesuwa się 3 px przy najechaniu), `tlink`, `field` (błąd: `aria-invalid`), `check`, `kicker`, `credit`, karta `rounded-lg border-line bg-surface-raised`.
- Brakujące komponenty: luki DS-02…DS-19 w `docs/design/mapa-ekranow.md` § 5; powstają przy S4 z tych tokenów.

## Sprawdzanie w CI (D127)

`bash .github/scripts/tokens.sh` (job „Wartości spoza tokenów”) nie sprawdza klas ze skali Tailwinda (`py-5`, `underline-offset-4`): te są dozwolone, ale powtarzany wzór ma mieć klasę albo komponent z katalogu. Skrypt przeszukuje `resources/views`, `resources/css` i `resources/js`. Zatrzymuje PR, gdy znajdzie kolor wpisany wprost (hex, `rgb`/`hsl`/`oklch`), klasę palety Tailwinda (`text-red-500`), `white`/`black` albo rozmiar w `[px]`. Dopuszczone:

- rozmiary układu w `[rem]`, np. `max-w-[40rem]`: to miary jednego miejsca, nie decyzje wyglądu;
- maile w `resources/views/mail`: klienci poczty nie czytają zmiennych CSS, więc kolory są tam wartościami tokenów wpisanymi ręcznie;
- `<meta name="theme-color">`, bo przeglądarka nie przyjmie tam zmiennej.

Kod PHP w `app/` nie jest sprawdzany. Kolory manifestu (`WebAppController`) i panelu (`AdminPanelProvider`) to wartości `krem-100` i `rdza-600`, a awatara obsługi w panelu (`LocalAvatarProvider`) `orzech-900` i `krem-100`; przy zmianie tokenu popraw je ręcznie.

Dostępność: `tests/Browser/AccessibilityTest.php` uruchamia axe na każdej stronie dla klienta (390 i 1440 px), w formularzu z błędami i w otwartym menu. Każde naruszenie, także drobne, zatrzymuje `Testy w przeglądarce`.

## Do zrobienia przy wdrożeniu (S4)

- Prototyp S4 dołącza `docs/design/tokens.css` zamiast własnego `@theme`.
- Zamiany względem K2: `text-[#8F470E]` → `text-ink-brand`; `text-[1.75rem] lg:text-[3.5rem]` → `text-tagline`; rozmiary nazwy przy logo → `text-brand-name`; `border-accent` → `border-action`; `text-lead` → `text-body`; `lg:pt-[4.5rem]` → odstęp z `space-section`.
- Sprawdzić renderem: `text-tagline` i `text-brand-name` to płynne skale (clamp), więc między 640 a 1280 px wychodzą trochę inne rozmiary niż progi w K2; nazwa w stopce ma osobny token `text-brand-footer` 24 px (D73).
