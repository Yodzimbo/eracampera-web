{{-- Zwykły tekst, nie HTML: bez zamiany znaków, bo „&” wyszłoby jako „&amp;”. --}}
{!! __('inquiry.sent.title') !!}

{!! $intro !!}

{!! mb_strtoupper(__('inquiry.sent.summary')) !!}
@foreach ($summary as $label => $value)
{!! $label !!}: {!! $value !!}
@endforeach

{!! mb_strtoupper(__('inquiry.sent.steps_title')) !!}
@foreach ($steps as ['title' => $title, 'text' => $text])
{!! $loop->iteration !!}. {!! $title !!}
   {!! $text !!}
@endforeach

{!! __('inquiry.other_term') !!}
{!! __('inquiry.mail.not_booking') !!}
@if ($company->phone)

{!! __('inquiry.prefer_call') !!} {!! $company->phone !!}
@endif

{!! config('app.name') !!}
{!! route('home') !!}
