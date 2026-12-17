{{-- Sekcja: zdjęcie i tekst pół na pół, na telefonie zdjęcie nad tekstem. Bez zdjęcia zostaje sam tekst. --}}
@props(['id', 'title', 'photo' => null, 'photoRight' => false])
<section aria-labelledby="{{ $id }}" {{ $attributes->class(['pt-(--space-section)', 'grid gap-x-16 gap-y-8 lg:grid-cols-2 lg:items-center' => $photo]) }}>
    @if ($photo)
        <x-photo :photo="$photo" loading="lazy" @class(['h-auto w-full rounded-lg', 'lg:order-2' => $photoRight]) />
    @endif
    <div class="min-w-0">
        <h2 id="{{ $id }}" class="text-h2 font-normal tracking-display">{{ $title }}</h2>
        {{ $slot }}
    </div>
</section>
