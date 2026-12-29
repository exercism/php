<?php

declare(strict_types=1);

namespace App\Service;

use Brick\VarExporter\ExportException;
use Brick\VarExporter\VarExporter;

use function array_filter;
use function array_is_list;
use function array_map;
use function array_reverse;
use function decbin;
use function dechex;
use function decoct;
use function implode;
use function is_array;
use function is_string;
use function ltrim;
use function mb_strlen;
use function preg_match;
use function str_repeat;
use function str_split;
use function strrev;
use function strtoupper;
use function strtr;

class Exporter
{
    /**
     * Longer lines are hard to read for students in the online editor.
     */
    public const int MAX_LINE_LENGTH = 62;

    /**
     * Exports a value on one line.
     * Strings containing a single quote or a line break are put in double quotes, to keep them readable.
     * Example: `export("can't")` returns `"can't"`, where `VarExporter` would return `'can\'t'`.
     *
     * @throws ExportException
     */
    public static function export(mixed $value): string
    {
        if (is_string($value)) {
            return self::exportString($value);
        }

        if (!is_array($value)) {
            return VarExporter::export($value, VarExporter::INLINE_ARRAY);
        }

        $items = [];
        foreach ($value as $key => $item) { // @mago-expect analyzer:mixed-assignment
            $items[] = self::keyPrefix($value, $key) . self::export($item);
        }

        return '[' . implode(', ', $items) . ']';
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
        $lines = '';
        foreach ($value as $key => $item) { // @mago-expect analyzer:mixed-assignment
            $prefix = self::keyPrefix($value, $key);
            $lines .=
                "\n" . $itemIndent . $prefix . self::exportWrapped($item, $indent + 4, mb_strlen($prefix) + 1) . ',';
        }

        return '[' . $lines . "\n" . str_repeat(' ', $indent) . ']';
    }

    /**
     * Exports a value on one line when it fits, and otherwise fills each line of an array with as many items as fit.
     * Use it in place of `exportWrapped()` for arrays that would take more than 8 lines with one item per line.
     * An item that is too long for a line of its own is filled the same way.
     * `$indent` and `$used` are the same as for `exportWrapped()`.
     *
     * @param non-negative-int $indent
     * @param non-negative-int $used
     *
     * @throws ExportException
     */
    public static function exportFilled(mixed $value, int $indent, int $used = 0): string
    {
        $inline = self::export($value);
        if (!is_array($value) || ($indent + $used + mb_strlen($inline)) <= self::MAX_LINE_LENGTH) {
            return $inline;
        }

        $itemIndent = $indent + 4;
        $lines = [];
        $line = '';
        foreach ($value as $key => $item) { // @mago-expect analyzer:mixed-assignment
            $prefix = self::keyPrefix($value, $key);
            $exported = $prefix . self::export($item) . ',';
            if (($itemIndent + mb_strlen($exported)) > self::MAX_LINE_LENGTH) {
                $lines[] = $line;
                $lines[] = $prefix . self::exportFilled($item, $itemIndent, mb_strlen($prefix) + 1) . ',';
                $line = '';
                continue;
            }

            $joined = ltrim($line . ' ' . $exported);
            if (($itemIndent + mb_strlen($joined)) <= self::MAX_LINE_LENGTH) {
                $line = $joined;
                continue;
            }

            $lines[] = $line;
            $line = $exported;
        }

        $lines[] = $line;
        $itemPadding = str_repeat(' ', $itemIndent);

        return (
            "[\n"
            . $itemPadding
            . implode("\n" . $itemPadding, array_filter($lines, static fn(string $line) => $line !== ''))
            . "\n"
            . str_repeat(' ', $indent)
            . ']'
        );
    }

    /**
     * Exports an integer as a PHP literal with a digit separator, for numbers that are easier to read in groups.
     * The bases are `dec` (thousands separator), `hex` (groups of 4 digits, 16 bits), `oct` (groups of 6 digits) and `bin` (groups of 8 digits, bytes).
     * Example: `exportInteger(1000000)` returns `1_000_000`, and `exportInteger(439041101, 'hex')` returns `0x1A2B_3C4D`.
     *
     * @param 'dec'|'hex'|'oct'|'bin' $base
     */
    public static function exportInteger(int $value, string $base = 'dec'): string
    {
        [$prefix, $digits, $groupSize] = match ($base) {
            'hex' => ['0x', strtoupper(dechex(abs($value))), 4],
            'oct' => ['0o', decoct(abs($value)), 6],
            'bin' => ['0b', decbin(abs($value)), 8],
            default => ['', (string) abs($value), 3],
        };

        $groups = array_map(strrev(...), array_reverse(str_split(strrev($digits), $groupSize)));

        return ($value < 0 ? '-' : '') . $prefix . implode('_', $groups);
    }

    /**
     * @throws ExportException
     */
    private static function exportString(string $value): string
    {
        if (preg_match("/['\n\r\t]/", $value) !== 1) {
            return VarExporter::export($value);
        }

        return (
            '"'
            . strtr($value, [
                '\\' => '\\\\',
                '"' => '\\"',
                '$' => '\\$',
                "\n" => '\\n',
                "\r" => '\\r',
                "\t" => '\\t',
            ])
            . '"'
        );
    }

    /**
     * @param array<mixed> $array
     *
     * @throws ExportException
     */
    private static function keyPrefix(array $array, int|string $key): string
    {
        return array_is_list($array) ? '' : self::export($key) . ' => ';
    }
}
