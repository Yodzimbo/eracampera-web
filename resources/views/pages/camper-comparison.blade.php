{{-- Porównanie wybranych modeli (s18). Wiersze i kolumny z panelu, składa je App\View\CamperComparison. --}}
@php
    $campers = $comparison->campers;
    $addable = $comparison->addable();
    $ready = $comparison->isReady();
    $quietLink = 'inline-flex min-h-11 items-center text-small text-ink-muted underline decoration-line-strong underline-offset-4 hover:text-ink';
    $sameHidden = 'group-has-[#tylko-roznice:checked]/compare:hidden';
@endphp
<x-layout :title="__('compare.title')" noindex>
    <section class="pt-(--space-section) pb-(--space-section) wrap-anywhere" aria-labelledby="porownanie-h1" @if ($restore) data-compare-restore="{{ route('campers.compare') }}" @endif>
        <div class="wrap group/compare">
            <x-page-header id="porownanie-h1" :title="__('compare.title')" :breadcrumb="__('compare.breadcrumb')" :parents="[__('campers.breadcrumb') => route('campers.index')]">
                @if ($ready)
                    {{ __('compare.intro') }} {{ $priceFrom === null ? '' : __('pricing.same_price') }}
                @endif
            </x-page-header>

            @if (! $ready)
                <div class="mt-(--space-content)">
                    @if ($campers->isEmpty())
                        <p>{{ __('compare.none') }}</p>
                    @else
                        <p>{{ __('compare.only.0') }} <strong class="font-semibold">{{ $campers->first()->model_name }}</strong>. {{ __('compare.only.1') }}</p>
                    @endif
                    @if ($addable->isNotEmpty())
                        <div class="mt-6 flex flex-wrap gap-3">
                            @foreach ($addable as $camper)
                                <a href="{{ $comparison::url($comparison->slugsWith($camper)) }}" class="btn btn-dark max-sm:w-full" data-compare-save="{{ $comparison->slugsWith($camper) }}">{{ __('compare.add', ['name' => $camper->model_name]) }}</a>
                            @endforeach
                        </div>
                    @endif
                    <a href="{{ route('campers.index') }}" class="tlink mt-4">{{ __('compare.all') }} <x-arrow /></a>
                </div>
            @else
                <div class="mt-(--space-content) flex flex-wrap items-center justify-between gap-x-6 gap-y-2">
                    <label class="inline-flex min-h-11 cursor-pointer items-center gap-2.5 font-medium"><input type="checkbox" id="tylko-roznice" class="check shrink-0" autocomplete="off">{{ __('compare.only_differences') }}</label>
                    <a href="{{ $comparison::url('') }}" class="{{ $quietLink }}" data-compare-save="">{{ __('compare.clear') }}</a>
                </div>
                {{-- Dwa modele mieszczą się na telefonie. Przy trzech i czterech widać dwa i brzeg następnego, a tabela przewija się
                    w swojej ramce (`relative`, żeby ukryte teksty dla czytnika nie rozpychały strony). --}}
                <div class="relative mt-6 overflow-x-auto">
                    <table @class(['w-full table-fixed border-t border-ink text-left', 'min-w-[max(135%,26rem)] sm:min-w-[46rem]' => $campers->count() === 3, 'min-w-[max(180%,34rem)] sm:min-w-[58rem]' => $campers->count() === 4])>
                        <caption class="sr-only">{{ __('compare.caption', ['names' => $campers->implode('model_name', ', ')]) }}</caption>
                        <thead>
                            <tr class="align-top">
                                <td class="w-[18%] max-sm:hidden"></td>
                                @foreach ($campers as $camper)
                                    <th scope="col" id="model-{{ $camper->slug }}" class="pb-4 font-normal max-sm:pr-3 sm:pl-6">
                                        {{-- Ten sam cel ma nazwa pod zdjęciem, dlatego klawiatura i czytnik pomijają ten link. --}}
                                        <a href="{{ route('campers.show', $camper->slug) }}" class="block" tabindex="-1" aria-hidden="true"><x-photo :photo="$camper->main_photo" class="aspect-[4/3] w-full object-cover" /></a>
                                        <a href="{{ route('campers.show', $camper->slug) }}" class="mt-1 inline-flex min-h-11 items-center font-semibold underline decoration-action decoration-2 underline-offset-4">{{ $camper->model_name }}</a>
                                        <span class="block text-small text-ink-muted">{{ $camper->body_type->getLabel() }} · {{ trans_choice('units.vehicles', $camper->units_count) }} {{ __('camper.in_fleet') }}</span>
                                        @if ($priceFrom !== null)
                                            <span class="mt-2 block text-ink-muted">{{ __('pricing.from') }} <strong class="font-semibold text-ink"><x-price :grosze="$priceFrom" /></strong> {{ __('pricing.per_day') }}</span>
                                        @endif
                                        <a href="{{ route('inquiries.create', ['kamper' => $camper->slug]) }}" class="btn btn-sm mt-3 w-full whitespace-normal text-center">{{ __('camper.inquiry') }}</a>
                                        <a href="{{ $comparison::url($comparison->slugsWithout($camper)) }}" class="{{ $quietLink }} mt-1" data-compare-save="{{ $comparison->slugsWithout($camper) }}"><span>{{ __('compare.remove') }}<span class="sr-only">: {{ $camper->model_name }}</span></span></a>
                                    </th>
                                @endforeach
                                @if ($addable->isNotEmpty())
                                    <td class="w-[18%] pb-4 pl-6 max-sm:hidden">
                                        <p class="text-small text-ink-muted">{{ __('compare.add_title') }}</p>
                                        @foreach ($addable as $camper)
                                            <a href="{{ $comparison::url($comparison->slugsWith($camper)) }}" class="tlink mt-2" data-compare-save="{{ $comparison->slugsWith($camper) }}">{{ __('compare.add', ['name' => $camper->model_name]) }}</a>
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                        </thead>
                        @foreach ($comparison->groups() as $title => $rows)
                            <tbody @class([$sameHidden => collect($rows)->every('same')])>
                                <tr><th scope="rowgroup" colspan="{{ $campers->count() }}" class="pb-1 pt-10 font-semibold"><span class="sticky left-0">{{ $title }}</span></th></tr>
                                @foreach ($rows as $row)
                                    {{-- Na telefonie nazwa pola stoi nad wartościami. `headers` mówi czytnikowi, który nagłówek należy do wartości. --}}
                                    @php($field = "pole-{$loop->parent->index}-{$loop->index}")
                                    <tr @class(['sm:hidden', $sameHidden => $row['same']])><th id="{{ $field }}-telefon" colspan="{{ $campers->count() }}" class="pt-3 font-normal text-ink-muted"><span class="sticky left-0">{{ $row['label'] }}</span></th></tr>
                                    <tr @class(['border-b border-line align-top', $sameHidden => $row['same']])>
                                        <th scope="row" id="{{ $field }}" class="py-3 font-normal text-ink-muted max-sm:hidden">{{ $row['label'] }}</th>
                                        @foreach ($row['values'] as $value)
                                            <td headers="model-{{ $campers[$loop->index]->slug }} {{ $field }} {{ $field }}-telefon" class="py-3 max-sm:pr-3 max-sm:pt-1 sm:pl-6">
                                                {{-- Po przewinięciu w bok nagłówka nie widać, więc na telefonie nazwa modelu stoi przy wartości. --}}
                                                @if ($campers->count() > 2)
                                                    <span class="block text-small text-ink-muted sm:hidden" aria-hidden="true">{{ $campers[$loop->index]->model_name }}</span>
                                                @endif
                                                @if ($value === null)
                                                    <span aria-hidden="true" class="text-ink-muted">—</span><span class="sr-only">{{ __('compare.missing') }}</span>
                                                @elseif ($value instanceof \App\Models\Camper)
                                                    <x-floor-plan :camper="$value" compact class="max-w-[24rem]" />
                                                @elseif (is_array($value))
                                                    <ul class="grid gap-1">
                                                        @foreach ($value as $item)
                                                            <li>{{ $item }}</li>
                                                        @endforeach
                                                    </ul>
                                                @elseif ($value instanceof \Illuminate\Support\HtmlString)
                                                    <x-rich-text :html="$value" />
                                                @else
                                                    {{ $value }}
                                                @endif
                                            </td>
                                        @endforeach
                                        @if ($addable->isNotEmpty())
                                            <td class="max-sm:hidden"></td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        @endforeach
                    </table>
                </div>
                <p class="mt-6 text-small text-ink-muted">{{ __('campers.fleet.note') }} {{ $campers->contains('photos_are_illustrative', true) ? __('compare.photos_note') : '' }} {{ __('compare.missing_note') }}</p>
                <p class="mt-2 hidden text-small text-ink-muted group-has-[#tylko-roznice:checked]/compare:block">{{ __('compare.only_differences_note') }}</p>
            @endif
        </div>
    </section>
    @if ($ready && $campers->pluck('floor_plan')->filter()->isNotEmpty())
        <x-floor-plan-dialog />
    @endif
</x-layout>
