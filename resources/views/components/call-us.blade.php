@props(['phone'])
@if ($phone)
    <p {{ $attributes }}>{{ __('inquiry.prefer_call') }} <x-phone-link :phone="$phone" class="tlink" /></p>
@endif
