<?php

declare(strict_types=1);

namespace App\View;

use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Treść dokumentu prawnego podzielona na wstęp i paragrafy. Paragraf zaczyna się od nagłówka „## § 1. Tytuł”.
 */
readonly class LegalText
{
    private const array TAGS = ['p', 'br', 'strong', 'em', 'a', 'ul', 'ol', 'li', 'h3', 'h4', 'table', 'thead', 'tbody', 'tr', 'th', 'td'];

    /** Ślady pracy nad projektem: pola do uzupełnienia, zmienne z innych tekstów, notatki i warianty. */
    private const string UNFINISHED = '/__[\p{Lu}\d_-]+__|__\w+[_-][\w-]+__|\{[^{}\n]*\}|(?i:notatka dla prawnika|do uzupełnienia)|Wariant [A-Z]\b|\bPROJEKT\b/u';

    /** Zapis, który strona pominie albo pokaże inaczej: znaczniki HTML, skreślenie, obrazek, podkreślony nagłówek. */
    private const string UNSUPPORTED = '/<(?![a-z][a-z\d+.-]*:|[^\s<>]+@)[\/!]?\p{L}[^<>]*>|<!--|~~|!\[|^.*\S.*\R {0,3}(?:-+|=+)[ \t]*$/mu';

    /**
     * @param  list<array{anchor: string, number: ?string, title: string, html: HtmlString}>  $sections
     */
    private function __construct(public ?HtmlString $intro, public array $sections) {}

    public static function fromMarkdown(?string $markdown): self
    {
        $html = Str::markdown((string) $markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
        $document = HTMLDocument::createFromString("<!DOCTYPE html><body>{$html}</body>", LIBXML_NOERROR, 'UTF-8');
        $parts = [''];
        $titles = [];

        foreach ($document->body->childNodes ?? [] as $node) {
            if ($node instanceof Element && $node->localName === 'h2') {
                $titles[] = trim((string) $node->textContent);
                $parts[] = '';
            } else {
                $parts[array_key_last($parts)] .= self::clean($document, $node);
            }
        }

        $intro = array_shift($parts);

        return new self(trim($intro) === '' ? null : new HtmlString($intro), self::sections($titles, $parts));
    }

    /** Pierwszy fragment, przez który dokument nie wygląda na gotowy. */
    public static function unfinishedPart(string $markdown): ?string
    {
        return self::firstMatch(self::UNFINISHED, $markdown);
    }

    /** Pierwszy fragment, którego klient nie zobaczy tak, jak go wpisano. */
    public static function unsupportedPart(string $markdown): ?string
    {
        return self::firstMatch(self::UNSUPPORTED, $markdown);
    }

    private static function firstMatch(string $pattern, string $markdown): ?string
    {
        return preg_match($pattern, $markdown, $matches) === 1 ? Str::limit(Str::squish($matches[0]), 60) : null;
    }

    private static function clean(HTMLDocument $document, Node $node): string
    {
        return strip_tags((string) str($document->saveHtml($node))->sanitizeHtml(), self::TAGS);
    }

    /**
     * @param  list<string>  $titles
     * @param  list<string>  $parts
     * @return list<array{anchor: string, number: ?string, title: string, html: HtmlString}>
     */
    private static function sections(array $titles, array $parts): array
    {
        $sections = [];
        $anchors = [];

        foreach ($titles as $index => $title) {
            $hasNumber = preg_match('/^§\s*(\d+\w*)\.?\s*(.*)$/u', $title, $matches) === 1;
            $anchor = $hasNumber ? 'par-'.Str::lower($matches[1]) : '';

            // Załącznik może liczyć paragrafy od nowa.
            if ($anchor === '' || in_array($anchor, $anchors, strict: true)) {
                $anchor = 'czesc-'.($index + 1);
            }

            $anchors[] = $anchor;
            $sections[] = [
                'anchor' => $anchor,
                'number' => $hasNumber ? "§\u{00A0}{$matches[1]}" : null,
                'title' => $hasNumber ? $matches[2] : $title,
                'html' => new HtmlString($parts[$index]),
            ];
        }

        return $sections;
    }
}
