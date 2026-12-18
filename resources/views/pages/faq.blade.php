{{-- FAQ (s10). Odpowiedzi są już oczyszczone i mają wartości zmiennych. --}}
<x-layout :title="__('faq.seo_title')" :description="__('faq.description')">
    <div class="wrap pb-(--space-section) wrap-anywhere">
        <section class="pt-(--space-section)" aria-labelledby="faq-h1">
            <x-page-header id="faq-h1" :title="__('faq.title')" :breadcrumb="__('faq.breadcrumb')">{{ __('faq.intro') }}</x-page-header>

            @if (! $groups)
                <p class="mt-(--space-content)">{{ __('faq.empty') }}</p>
            @else
                <nav class="mt-(--space-content)" aria-label="{{ __('faq.index') }}">
                    <ul class="flex flex-wrap gap-x-6 gap-y-1">
                        @foreach ($groups as $group)
                            <li><a href="#{{ $group->anchor() }}" class="qlink inline-flex min-h-11 items-center font-semibold">{{ $group->getLabel() }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </section>

        @foreach ($groups as $group)
            <x-page-section :id="$group->anchor().'-h2'" :anchor="$group->anchor()" :title="__('faq.groups.'.$group->value)">
                <div class="mt-6 border-b border-line-strong">
                    @foreach ($questions[$group->value] as ['item' => $item, 'answer' => $answer])
                        <x-accordion-item :title="$item->question">
                            <x-rich-text :html="$answer" class="grid gap-y-2" />
                            @if ($item->link)
                                <a href="{{ $item->link->url() }}" class="tlink mt-1">{{ $item->link->getLabel() }} <x-arrow /></a>
                            @endif
                        </x-accordion-item>
                    @endforeach
                </div>
            </x-page-section>
        @endforeach

        <x-inquiry-cta>
            <a href="{{ route('contact') }}" class="tlink">{{ __('faq.ask') }} <x-arrow /></a>
        </x-inquiry-cta>
    </div>
</x-layout>
