<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\CanonicalData\LabeledTest;
use App\Model\CanonicalData\LabeledTestGroup;
use Brick\VarExporter\ExportException;
use InvalidArgumentException;

use function array_map;
use function count;
use function implode;
use function mb_strtoupper;
use function mb_substr;

class TemplateFunctions
{
    /**
     * Returns the PHP string literal for a `#[TestDox()]` attribute, built from the descriptions of 1 to 4 nested cases.
     * Example: `testdox(group, case)` returns `'Group description -> Case description'`.
     *
     * @throws ExportException
     */
    public static function testdox(LabeledTest|LabeledTestGroup ...$cases): string
    {
        if (count($cases) < 1 || count($cases) > 4) {
            throw new InvalidArgumentException('testdox() takes 1 to 4 cases, got ' . count($cases));
        }

        $testdox = implode(' -> ', array_map(
            static fn(LabeledTest|LabeledTestGroup $case) => (
                mb_strtoupper(mb_substr($case->description, 0, 1)) . mb_substr($case->description, 1)
            ),
            $cases,
        ));

        return Exporter::export($testdox);
    }
}
