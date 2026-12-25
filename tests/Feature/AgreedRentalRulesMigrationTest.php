<?php

declare(strict_types=1);

use App\Models\RentalTerms;
use App\Models\Season;
use Database\Seeders\RentalTermsSeeder;
use Database\Seeders\SeasonSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

function agreedRulesMigration(): Migration
{
    return require database_path('migrations/2026_12_25_140000_apply_agreed_rental_rules.php');
}

/** @param  array<string, mixed>  $terms */
function saveOldTerms(array $terms): void
{
    DB::table('rental_terms')->update(array_map(fn (mixed $value): mixed => is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : $value, $terms));
}

const OLD_TERMS = [
    'deposit_return_days' => 7, 'deposit_settlement_days' => 14, 'advance_percent' => 30, 'deposit_grosze' => 5000_00,
    'excluded_countries' => ['Ukraina', 'Białoruś', 'Rosja', 'Turcja', 'Mołdawia'],
    'cancellation_tiers' => [['days_before' => 30, 'refund_percent' => 100], ['days_before' => 15, 'refund_percent' => 50], ['days_before' => 0, 'refund_percent' => 0]],
    'extra_charges' => [
        ['name' => 'Spóźnienie', 'amount_grosze' => 150_00, 'unit' => 'za rozpoczętą godzinę'], ['name' => 'Nieopróżniona kaseta WC', 'amount_grosze' => 500_00, 'unit' => null],
        ['name' => 'Niezrzucona woda szara', 'amount_grosze' => 150_00, 'unit' => null], ['name' => 'Tankowanie za klienta', 'amount_grosze' => 150_00, 'unit' => 'oprócz kosztu paliwa'],
        ['name' => 'Palenie w kamperze', 'amount_grosze' => 1500_00, 'unit' => null],
    ],
];

const OLD_PERIODS = [
    'Sezon niski' => [['from' => '11-01', 'to' => '03-31']],
    'Sezon średni' => [['from' => '04-01', 'to' => '04-30'], ['from' => '05-04', 'to' => '06-14'], ['from' => '09-01', 'to' => '10-31']],
    'Sezon wysoki' => [['from' => '06-15', 'to' => '08-31'], ['from' => '05-01', 'to' => '05-03']],
];

it('dane startowe dostają te same zasady, które daje dziś seeder', function () {
    $this->seed([RentalTermsSeeder::class, SeasonSeeder::class]);
    $fields = ['cancellation_tiers', 'extra_charges', 'excluded_countries', 'balance_due_days', 'service_fee_grosze', 'mileage_limit', 'deposit_method', 'deposit_settlement_days', 'pet_policy', 'pet_fee_grosze'];
    $terms = RentalTerms::current()->only($fields);
    $seasons = Season::query()->ordered()->get(['name', 'periods', 'includes_easter'])->toArray();

    agreedRulesMigration()->down();
    saveOldTerms([...array_fill_keys(['balance_due_days', 'service_fee_grosze', 'mileage_limit', 'deposit_method', 'pet_policy', 'pet_fee_grosze'], null), ...OLD_TERMS]);
    foreach (OLD_PERIODS as $name => $periods) {
        DB::table('seasons')->where('name', $name)->update(['periods' => json_encode($periods)]);
    }
    agreedRulesMigration()->up();

    expect(RentalTerms::current()->only($fields))->toEqual($terms)
        ->and(Season::query()->ordered()->get(['name', 'periods', 'includes_easter'])->toArray())->toEqual($seasons);
});

it('zasady i terminy zmienione w panelu zostają, a progi zachowują wartość', function () {
    agreedRulesMigration()->down();
    saveOldTerms([...OLD_TERMS, 'extra_charges' => [['name' => 'Własna opłata', 'amount_grosze' => 1_00, 'unit' => null]]]);
    foreach (OLD_PERIODS as $name => $periods) {
        DB::table('seasons')->insert(['name' => $name, 'price_per_day_grosze' => 1_00, 'min_days' => 1, 'periods' => json_encode($name === 'Sezon wysoki' ? [['from' => '07-01', 'to' => '08-31']] : $periods)]);
    }
    agreedRulesMigration()->up();

    expect(RentalTerms::current())
        ->cancellation_tiers->toEqual([['days_before' => 30, 'retained_percent' => 0], ['days_before' => 15, 'retained_percent' => 15], ['days_before' => 0, 'retained_percent' => 30]])
        ->extra_charges->toEqual([['name' => 'Własna opłata', 'amount_grosze' => 1_00, 'unit' => null]])
        ->service_fee_grosze->toBeNull()
        ->and(Season::query()->firstWhere('name', 'Sezon niski')->periods)->toEqual(OLD_PERIODS['Sezon niski'])
        ->and(Season::query()->where('includes_easter', true)->exists())->toBeFalse();

    agreedRulesMigration()->down();
    expect(json_decode((string) DB::table('rental_terms')->value('cancellation_tiers'), true))->toEqual(OLD_TERMS['cancellation_tiers']);
    agreedRulesMigration()->up();
});
