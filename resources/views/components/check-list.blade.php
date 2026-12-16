@props(['items'])
<ul {{ $attributes->class('grid gap-y-1.5') }}>
    @foreach ($items as $item)
        <li class="flex gap-2.5"><x-check /><span class="min-w-0 wrap-anywhere">{{ $item }}</span></li>
    @endforeach
</ul>
