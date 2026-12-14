<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\CanonicalData\LabeledTest;
use App\Model\CanonicalData\LabeledTestGroup;
use Brick\VarExporter\ExportException;
use Brick\VarExporter\VarExporter;
use InvalidArgumentException;

use function addcslashes;
use function array_is_list;
use function array_map;
use function count;
use function implode;
use function is_array;
use function mb_strlen;
use function mb_strtoupper;
use function mb_substr;
use function str_contains;
use function str_repeat;

class TemplateFunctions
{
    /**
     * Longer lines are hard to read for students in the online editor.
     */
    public const int MAX_LINE_LENGTH = 62;

    /**
     * @throws ExportException
     */
    public static function export(mixed $value): string
    {
        return VarExporter::export($value, VarExporter::INLINE_ARRAY);
    }

    /**
     * Returns the PHP string literal for a `#[TestDox()]` attribute, built from the descriptions of 1 to 4 nested cases.
     * Example: `testdox(group, case)` returns `'Group description -> Case description'`.
     * Descriptions containing a single quote are put in double quotes, to keep them readable.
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

        if (str_contains($testdox, "'")) {
            return '"' . addcslashes($testdox, '\\"$') . '"';
        }

        return self::export($testdox);
    }

    /**
     * Exports a value on one line when it fits, and otherwise puts each item of an array on its own line.
     * `$indent` is the indentation of the line the value starts on.
     * `$used` is the number of other characters on that line, such as `flatten(` and `)` around the value.
     *
     * @param non-negative-int $indent
     * @param non-negative-int $used
     *
     * @throws ExportException
     */
    public static function exportWrapped(mixed $value, int $indent, int $used = 0): string
    {
        $inline = self::export($value);
        if (!is_array($value) || ($indent + $used + mb_strlen($inline)) <= self::MAX_LINE_LENGTH) {
            return $inline;
        }

        $itemIndent = str_repeat(' ', $indent + 4);
        $isList = array_is_list($value);
        $lines = '';
        foreach ($value as $key => $item) { // @mago-expect analyzer:mixed-assignment
            $prefix = $isList ? '' : self::export($key) . ' => ';
            $lines .=
                "\n" . $itemIndent . $prefix . self::exportWrapped($item, $indent + 4, mb_strlen($prefix) + 1) . ',';
        }

        return '[' . $lines . "\n" . str_repeat(' ', $indent) . ']';
    }
}
