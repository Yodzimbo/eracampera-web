<?php

declare(strict_types=1);

use Carbon\CarbonInterface;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->travelTo('2027-05-04 12:00:00');
});

it('T-09: harmonogram czyści nieudane zadania codziennie o trzeciej w nocy, po 90 dniach', function () {
    Artisan::all();
    $events = collect(app(Schedule::class)->events())->filter(fn ($event): bool => str_contains((string) $event->command, 'queue:prune-failed'));

    expect($events)->toHaveCount(1)
        ->and($events->first()->command)->toEndWith(' queue:prune-failed --hours=2160')
        ->and($events->first()->expression)->toBe('0 3 * * *')
        ->and($events->first()->timezone)->toBe('Europe/Warsaw');
});

it('T-09: czyszczenie usuwa nieudane zadania starsze niż 90 dni, a młodsze zostawia', function () {
    $failedJob = fn (CarbonInterface $failedAt): array => [
        'uuid' => (string) Str::uuid(), 'connection' => 'database', 'queue' => 'default',
        'payload' => '{}', 'exception' => 'RuntimeException', 'failed_at' => $failedAt,
    ];
    DB::table('failed_jobs')->insert([$failedJob(now()->subDays(90)->subMinute()), $failedJob(now()->subDays(90)->addMinute())]);

    $this->artisan('queue:prune-failed', ['--hours' => 2160])->assertSuccessful();

    expect(DB::table('failed_jobs')->value('failed_at'))->toStartWith('2027-02-03 12:01');
    $this->assertDatabaseCount('failed_jobs', 1);
});
