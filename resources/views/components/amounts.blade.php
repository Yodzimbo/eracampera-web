{{-- Opis z lewej, kwota z prawej. Wartość to tekst albo lista wierszy. --}}
@props(['rows'])
<dl {{ $attributes->class('border-b border-line-strong') }}>
    @foreach ($rows as $label => $amounts)
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 border-t border-line-strong py-2">
            <dt class="min-w-0">{{ $label }}</dt>
            <dd class="ml-auto min-w-0 text-right font-semibold">@foreach ((array) $amounts as $amount)<span class="block">{{ $amount }}</span>@endforeach</dd>
        </div>
    @endforeach
</dl>
