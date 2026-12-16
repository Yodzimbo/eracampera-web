{{-- Jedyne miejsce, które wypisuje HTML z edytora w panelu. Najpierw go oczyszcza. --}}
@props(['html'])
<div {{ $attributes->class('[&_strong]:font-semibold') }}>{!! str($html)->sanitizeHtml() !!}</div>
