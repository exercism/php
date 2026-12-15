<?php

declare(strict_types=1);

namespace App\Tests;

use App\Service\Exporter;
use Brick\VarExporter\ExportException;
use PHPUnit\Framework\TestCase;

class ExporterTest extends TestCase
{
    /**
     * @throws ExportException
     */
    public function testExportWrappedKeepsShortValuesOnOneLine(): void
    {
        static::assertSame('[1, 2, 3]', Exporter::exportWrapped([1, 2, 3], 12));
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
            PHP, Exporter::exportWrapped($value, 0));
    }

    /**
     * @throws ExportException
     */
    public function testExportWrappedCountsTheOtherCharactersOnTheLine(): void
    {
        $value = range(10, 24);

        static::assertSame('[10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24]', Exporter::exportWrapped(
            $value,
            2,
        ));
        static::assertSame(16, substr_count(Exporter::exportWrapped($value, 2, 1), "\n"));
    }

    /**
     * @throws ExportException
     */
    public function testExportUsesDoubleQuotesForSingleQuotesAndLineBreaks(): void
    {
        static::assertSame("'plain'", Exporter::export('plain'));
        static::assertSame('"can\'t"', Exporter::export('can\'t'));
        static::assertSame('"one,\\ntwo \\"\\$3\\""', Exporter::export("one,\ntwo \"$3\""));
        static::assertSame('["don\'t" => 2, 1 => ["it\'s", \'it\'], 2 => [1.0, true, null]]', Exporter::export([
            "don't" => 2,
            1 => ["it's", 'it'],
            2 => [1.0, true, null],
        ]));
    }

    /**
     * @throws ExportException
     */
    public function testExportFilledKeepsShortValuesOnOneLine(): void
    {
        static::assertSame('[1, 2, 3]', Exporter::exportFilled([1, 2, 3], 12));
    }

    /**
     * @throws ExportException
     */
    public function testExportFilledFillsLinesWithItemsOfLongArrays(): void
    {
        $value = ['first' => range(1, 29), 'second' => [1, 2], 'third' => 3];

        static::assertSame(<<<'PHP'
            [
                'first' => [
                    1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16,
                    17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29,
                ],
                'second' => [1, 2], 'third' => 3,
            ]
            PHP, Exporter::exportFilled($value, 0));
    }
}
