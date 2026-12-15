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

    private function case(string $description): LabeledTest
    {
        return new LabeledTest('uuid', $description, 'property', [], null);
    }
}
