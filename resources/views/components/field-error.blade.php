@props(['field'])
@error($field)
    <p {{ $attributes->class('err')->merge(['id' => "blad-{$field}"]) }}><x-status-icon type="error" /><span class="min-w-0">{{ $message }}</span></p>
@enderror
