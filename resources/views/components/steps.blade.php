{{-- Ponumerowane kroki na pionowej linii. `steps` to lista z `title` i `text`; tytuły mogą się powtarzać, a pusty tekst się nie pokazuje. --}}
@props(['steps'])
<ol {{ $attributes->class('relative grid gap-y-7 border-l border-action pl-6 lg:gap-y-9 lg:pl-8') }}>
    @foreach ($steps as ['title' => $title, 'text' => $text])
        <li class="relative min-w-0">
            <span aria-hidden="true" class="step-dot"></span>
            <p class="font-display text-small font-semibold text-ink-muted">{{ __('inquiry.step', ['number' => $loop->iteration]) }}</p>
            <h3 class="mt-1 text-body font-semibold leading-snug">{{ $title }}</h3>
            @if (filled((string) $text))
                <p class="mt-2 text-ink-muted">{{ $text }}</p>
            @endif
        </li>
    @endforeach
</ol>
