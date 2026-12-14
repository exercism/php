<?php

declare(strict_types=1);

namespace App\Tests;

use App\Model\CanonicalData\LabeledTest;
use App\Model\CanonicalData\LabeledTestGroup;
use App\Service\TemplateFunctions;
use Brick\VarExporter\ExportException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class TemplateFunctionsTest extends TestCase
{
    /**
     * @throws ExportException
     */
    public function testTestdoxUppercasesTheFirstLetter(): void
    {
        static::assertSame("'Empty iSBN'", TemplateFunctions::testdox($this->case('empty iSBN')));
    }

    /**
     * @throws ExportException
     */
    public function testTestdoxJoinsNestedCases(): void
    {
        static::assertSame("'A -> B -> C -> D'", TemplateFunctions::testdox(
            new LabeledTestGroup('a', []),
            new LabeledTestGroup('b', []),
            new LabeledTestGroup('c', []),
            $this->case('d'),
        ));
    }

    /**
     * @throws ExportException
     */
    public function testTestdoxUsesDoubleQuotesForSingleQuotes(): void
    {
        static::assertSame(
            '"Can\'t cost \\$1 or \\"2\\""',
            TemplateFunctions::testdox($this->case('can\'t cost $1 or "2"')),
        );
    }

    /**
     * @throws ExportException
     */
    public function testTestdoxRejectsMoreThanFourCases(): void
    {
        $this->expectException(InvalidArgumentException::class);

        TemplateFunctions::testdox(...array_fill(0, 5, $this->case('a')));
    }

    /**
     * @throws ExportException
     */
    public function testExportWrappedKeepsShortValuesOnOneLine(): void
    {
        static::assertSame('[1, 2, 3]', TemplateFunctions::exportWrapped([1, 2, 3], 12));
    }

    /**
     * @throws ExportException
     */
    public function testExportWrappedPutsItemsOfLongArraysOnTheirOwnLines(): void
    {
        $value = ['first' => range(1, 14), 'second' => [1, 2]];

        static::assertSame(<<<'PHP'
            [
                'first' => [
                    1,
                    2,
                    3,
                    4,
                    5,
                    6,
                    7,
                    8,
                    9,
                    10,
                    11,
                    12,
                    13,
                    14,
                ],
                'second' => [1, 2],
            ]
            PHP, TemplateFunctions::exportWrapped($value, 0));
    }

    /**
     * @throws ExportException
     */
    public function testExportWrappedCountsTheOtherCharactersOnTheLine(): void
    {
        $value = range(10, 24);

        static::assertSame('[10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24]', TemplateFunctions::exportWrapped(
            $value,
            2,
        ));
        static::assertSame(16, substr_count(TemplateFunctions::exportWrapped($value, 2, 1), "\n"));
    }

    private function case(string $description): LabeledTest
    {
        return new LabeledTest('uuid', $description, 'property', [], null);
    }
}
