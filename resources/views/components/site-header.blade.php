<header class="sticky top-0 z-40 border-b border-line bg-surface">
    <div class="wrap flex h-(--header-h) items-center gap-2 lg:gap-8">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 whitespace-nowrap font-display text-brand-name font-semibold text-ink-brand lg:gap-2.5"><img src="{{ asset('images/logo-badge.png') }}" alt="" width="170" height="192" class="h-9 w-auto sm:h-11 lg:h-14"><span class="max-[22.5rem]:sr-only">{{ __('navigation.brand') }}</span></a>
        <nav aria-label="{{ __('navigation.main') }}" class="hidden lg:block">
            <ul class="flex gap-6 text-small font-medium">
                @foreach ($links as $label => $url)
                    <li><a href="{{ $url }}" class="inline-flex min-h-11 items-center hover:underline hover:decoration-action hover:decoration-2 hover:underline-offset-8">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
        {{-- Od 1280 px: węziej sześć pozycji, telefon i przycisk zapytania się nie mieszczą. --}}
        @if ($phone)
            <x-phone-link :phone="$phone" icon class="ml-auto hidden min-h-11 items-center gap-2 whitespace-nowrap text-small font-medium xl:inline-flex" />
        @endif
        <a href="{{ route('inquiries.create') }}" @class(['btn btn-sm ml-auto lg:min-h-12 lg:px-6 lg:text-body', 'xl:ml-0' => $phone])><span>{{ __('navigation.inquiry.0') }}<span class="max-lg:sr-only"> {{ __('navigation.inquiry.1') }}</span> {{ __('navigation.inquiry.2') }}</span></a>
        <button type="button" class="inline-flex size-11 shrink-0 items-center justify-center rounded-sm border border-line-strong lg:hidden noscript:hidden" aria-label="{{ __('navigation.menu') }}" aria-expanded="false" aria-controls="menu-mobile" data-menu-toggle>
            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M4 8h16M4 16h16"/></svg>
        </button>
    </div>
    {{-- Na niskim ekranie menu przewija się samo, bo nagłówek jest przyklejony. --}}
    <div id="menu-mobile" class="max-h-[calc(100dvh-var(--header-h))] overflow-y-auto border-t border-line lg:hidden" hidden>
        <nav aria-label="{{ __('navigation.menu') }}" class="wrap pb-4 pt-2">
            <ul class="grid text-body">
                @foreach ($menuLinks as $label => $url)
                    <li class="border-b border-line last:border-b-0"><a href="{{ $url }}" class="flex min-h-12 items-center">{{ $label }}</a></li>
                @endforeach
                @if ($phone)
                    <li><x-phone-link :phone="$phone" icon class="flex min-h-12 items-center gap-2" /></li>
                @endif
            </ul>
        </nav>
    </div>
</header>
