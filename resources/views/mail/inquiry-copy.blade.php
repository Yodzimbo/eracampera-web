{{-- Zwykły tekst, nie HTML: bez zamiany znaków, bo „&” wyszłoby jako „&amp;”. --}}
@if ($correction)
To zapytanie jest nieaktualne. Klient poprawił dane, nowe mają numer {!! $correction !!}.

@endif
@if ($inquiry->corrected_ref)
Klient poprawił zapytanie. To zastępuje numer {!! $inquiry->corrected_ref !!}.

@endif
Kamper: {!! $inquiry->camperLabel() !!}
Termin: {!! $inquiry->term() !!}
Osoby: {!! $inquiry->people !!}

Imię i nazwisko: {!! $inquiry->name !!}
E-mail: {!! $inquiry->email ?? 'brak' !!}
Telefon: {!! $inquiry->phone ?? 'brak' !!}

Wiadomość:
{!! $inquiry->message ?? 'brak' !!}

--
Numer zgłoszenia: {!! $inquiry->external_ref !!}
Formularz: {!! $inquiry->source->getLabel() !!}
Pierwsza strona: {!! $inquiry->landing_page ?? 'brak' !!}
Kampania (UTM): {!! $inquiry->campaign() ?: 'brak' !!}
W panelu: {!! route('filament.admin.resources.inquiries.view', $inquiry) !!}
