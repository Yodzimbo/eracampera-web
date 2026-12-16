@props(['field'])
@error($field)
    <p id="blad-{{ $field }}" {{ $attributes->class('err') }}><x-status-icon type="error" /><span class="min-w-0">{{ $message }}</span></p>
@enderror
