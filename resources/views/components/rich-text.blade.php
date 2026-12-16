{{--
    Jedyne miejsce, które wypisuje HTML z edytora w panelu. Najpierw go oczyszcza.
    Edytor przyjmuje wklejone nagłówki i linki, choć nie ma ich na pasku; z nich zostaje sam tekst.
--}}
@props(['html'])
<div {{ $attributes->class('[&_strong]:font-semibold') }}>{!! strip_tags((string) str($html)->sanitizeHtml(), ['p', 'br', 'strong', 'ul', 'ol', 'li']) !!}</div>
