{{-- Terminy i to, co się wtedy dzieje: „kiedy” z lewej, pogrubiony skutek i opis z prawej, na telefonie pod spodem. --}}
@props(['rows'])
<dl {{ $attributes->class('border-b border-line-strong') }}>
    @foreach ($rows as $row)
        <div class="grid gap-x-10 border-t border-line-strong py-3 sm:grid-cols-2">
            <dt class="min-w-0 text-ink-muted first-letter:uppercase">{{ $row['when'] }}</dt>
            <dd class="min-w-0"><strong class="font-semibold">{{ $row['what'] }}</strong>@if ($row['note']) <span class="block">{{ $row['note'] }}</span>@endif</dd>
        </div>
    @endforeach
</dl>
