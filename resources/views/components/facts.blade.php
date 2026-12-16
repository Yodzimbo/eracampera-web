{{-- Fakty na rzut oka: etykieta => wartość (D38). --}}
@props(['facts'])
<dl {{ $attributes->class('grid grid-cols-2 gap-x-6') }}>
    @foreach ($facts as $label => $value)
        <div class="min-w-0 border-t border-line-strong py-3">
            <dt class="text-small text-ink-muted">{{ $label }}</dt>
            <dd class="mt-0.5 font-semibold">{{ $value }}</dd>
        </div>
    @endforeach
</dl>
