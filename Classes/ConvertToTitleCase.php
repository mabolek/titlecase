<?php

declare(strict_types=1);

namespace Mabolek\TitleCase;

use Mabolek\Highlevel\Integration\FieldButton\FieldButton;
use Mabolek\Highlevel\Settings\ExtensionSetting;
use Mabolek\Highlevel\Value\YamlValue;

#[FieldButton(new ExtensionSetting('titlecase', 'tablesAndFields'), label: 'Convert to Title Case', confirm: false)]
#[YamlValue('TitleCase')]
final readonly class ConvertToTitleCase
{
    /**
     * @param list<string> $lowercase Words that stay lowercase unless they are first, last, or follow a colon
     */
    public function __construct(
        private array $lowercase = [
            'a', 'an', 'and', 'as', 'at', 'but', 'by', 'for', 'if', 'in', 'nor', 'of', 'off', 'on', 'or', 'per',
            'the', 'to', 'up', 'via', 'yet',
        ],
    ) {
    }

    public function __invoke(string $value): string
    {
        $words = explode(' ', $value);
        $filled = array_keys(array_filter($words, static fn(string $word): bool => $word !== ''));
        $first = $filled[0] ?? 0;
        $last = $filled[count($filled) - 1] ?? 0;
        $afterColon = false;

        foreach ($words as $index => $word) {
            $alwaysUppercase = $afterColon || $index === $first || $index === $last;
            $afterColon = str_ends_with($word, ':');
            $words[$index] = $this->convertWord($word, $alwaysUppercase);
        }

        return implode(' ', $words);
    }

    private function convertWord(string $word, bool $alwaysUppercase): string
    {
        // Leave names, versions, and addresses alone: TYPO3, iPhone, v14, example.com, me@example.com
        if (preg_match('/\d|\p{L}\p{Lu}|\p{L}[.\/@]\p{L}/u', $word) === 1) {
            return $word;
        }

        if (!$alwaysUppercase && in_array(mb_strtolower(trim($word, '.,;:!?()"')), $this->lowercase, true)) {
            return mb_strtolower($word);
        }

        // The first letter of the word, and of each part of a hyphenated word
        return (string)preg_replace_callback(
            '/(^[^\p{L}]*|-)(\p{L})/u',
            static fn(array $match): string => $match[1] . mb_strtoupper($match[2]),
            $word
        );
    }
}
