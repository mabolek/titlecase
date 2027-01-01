<?php

declare(strict_types=1);

namespace Mabolek\TitleCase;

use Mabolek\Highlevel\Integration\FieldButton\FieldButton;
use Mabolek\Highlevel\Settings\ExtensionSetting;
use Mabolek\Highlevel\Value\Transform\ChangeCase;
use Mabolek\Highlevel\Value\Transform\Option\LetterCase;
use Mabolek\Highlevel\Value\ValueTransformer;
use Mabolek\Highlevel\Value\YamlValue;

#[FieldButton(
    new ExtensionSetting('titlecase', 'tablesAndFields'),
    label: 'LLL:EXT:titlecase/Resources/Private/Language/locallang.xlf:convertToTitleCase',
    confirm: false,
)]
#[YamlValue('TitleCase')]
final readonly class ConvertToTitleCase implements ValueTransformer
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

            if (!$this->isName($word)) {
                $case = $alwaysUppercase || !$this->isLowercase($word) ? LetterCase::Capitalize : LetterCase::Lower;

                // The same as "!ChangeCase" in YAML
                $words[$index] = (new ChangeCase($case))($word);
            }
        }

        return implode(' ', $words);
    }

    /**
     * Names, versions, and addresses stay as they are: TYPO3, iPhone, v14, example.com, me@example.com
     */
    private function isName(string $word): bool
    {
        return preg_match('/\d|\p{L}\p{Lu}|\p{L}[.\/@]\p{L}/u', $word) === 1;
    }

    private function isLowercase(string $word): bool
    {
        return in_array(mb_strtolower(trim($word, '.,;:!?()"')), $this->lowercase, true);
    }
}
