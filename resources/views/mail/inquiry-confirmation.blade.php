{{-- Programy pocztowe nie znają zmiennych CSS ani Tailwinda, więc kolory z docs/design/tokens.css są tu wpisane wprost. --}}
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('inquiry.sent.title') }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F6F1EA; color: #2B1F17; font-family: Arial, Helvetica, sans-serif; font-size: 16px; line-height: 1.5;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td align="center" style="padding: 32px 20px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 560px;">
                <tr>
                    <td align="left" style="word-break: break-word;">
                        <p style="margin: 0 0 24px;"><a href="{{ route('home') }}" style="color: #8F470E; font-size: 18px; font-weight: bold; text-decoration: none;">{{ config('app.name') }}</a></p>
                        <h1 style="margin: 0 0 12px; font-size: 24px; line-height: 1.25; font-weight: normal;">{{ __('inquiry.sent.title') }}</h1>
                        <p style="margin: 0 0 28px;">{{ $intro }}</p>

                        <h2 style="margin: 0 0 12px; font-size: 16px;">{{ __('inquiry.sent.summary') }}</h2>
                        <table cellpadding="0" cellspacing="0" border="0" width="100%" style="margin: 0 0 32px; border-bottom: 1px solid #8E7766;">
                            @foreach ($summary as $label => $value)
                                <tr>
                                    <th scope="row" align="left" valign="top" style="width: 88px; padding: 10px 12px 10px 0; border-top: 1px solid #8E7766; color: #6A5444; font-size: 14px; font-weight: normal;">{{ $label }}</th>
                                    <td align="left" valign="top" style="padding: 10px 0; border-top: 1px solid #8E7766;">{{ $value }}</td>
                                </tr>
                            @endforeach
                        </table>

                        <h2 style="margin: 0 0 12px; font-size: 16px;">{{ __('inquiry.sent.steps_title') }}</h2>
                        @foreach ($steps as ['title' => $title, 'text' => $text])
                            <p style="margin: 0 0 16px;"><strong>{{ $loop->iteration }}. {{ $title }}</strong><br><span style="color: #6A5444;">{{ $text }}</span></p>
                        @endforeach

                        <p style="margin: 28px 0 0;">{{ __('inquiry.other_term') }}</p>
                        <p style="margin: 12px 0 0;">{{ __('inquiry.mail.not_booking') }}</p>
                        @if ($company->phone)
                            <p style="margin: 12px 0 0;">{{ __('inquiry.prefer_call') }} <x-phone-link :phone="$company->phone" style="color: #8F470E;" /></p>
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
