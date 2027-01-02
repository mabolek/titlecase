<?php

declare(strict_types=1);

namespace Mabolek\TitleCase\Tests\Unit;

use Mabolek\TitleCase\ConvertToTitleCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class ConvertToTitleCaseTest extends UnitTestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function textDataProvider(): array
    {
        return [
            'empty' => ['', ''],
            'short words' => ['a tale of two cities', 'A Tale of Two Cities'],
            'short word that is not lowercase' => ['Lord Of The Rings', 'Lord of the Rings'],
            'short word at the end' => ['the one to look up', 'The One to Look Up'],
            'short word after a colon' => ['TYPO3: a history', 'TYPO3: A History'],
            'short word with a comma' => ['what it is for, and why', 'What It Is for, and Why'],
            'names' => ['the iPhone and TYPO3', 'The iPhone and TYPO3'],
            'versions' => ['news in v14.3', 'News in v14.3'],
            'addresses' => ['write to me@example.com or visit example.com', 'Write to me@example.com or Visit example.com'],
            'other letters' => ['über den wolken', 'Über Den Wolken'],
            'spaces' => [' two  spaces ', ' Two  Spaces '],
        ];
    }

    #[Test]
    #[DataProvider('textDataProvider')]
    public function textIsConverted(string $text, string $expected): void
    {
        self::assertSame($expected, (new ConvertToTitleCase())($text));
    }

    #[Test]
    public function convertedTextStaysTheSame(): void
    {
        $convert = new ConvertToTitleCase();

        self::assertSame('The Art of Code: A Story', $convert($convert('the art of code: a story')));
    }

    #[Test]
    public function lowercaseWordsCanBeChanged(): void
    {
        $convert = new ConvertToTitleCase(['with']);

        self::assertSame('Coffee with Milk Or Sugar', $convert('coffee with milk or sugar'));
    }
}
