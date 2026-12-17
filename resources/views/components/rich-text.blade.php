{{-- Tekst z edytora w panelu. Oczyszcza go EditorHtml, a tekst ze zmiennymi jest już oczyszczony (ContentVariables::html). --}}
@props(['html'])
<div {{ $attributes->class('[&_strong]:font-semibold [&_ul]:list-disc [&_ol]:list-decimal [&_:is(ul,ol)]:pl-5') }}>{{ $html instanceof \Illuminate\Support\HtmlString ? $html : \App\View\EditorHtml::clean($html) }}</div>
