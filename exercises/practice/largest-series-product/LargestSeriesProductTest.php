<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class LargestSeriesProductTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'LargestSeriesProduct.php';
    }

    /**
     * Since PHP can only support Integers between +/- 9223372036854775807
     * and leading zeros are interpreted by PHP as octal number indicators
     * we will deal with the series of digits as strings to avoid having them
     * cast to floats or loose the leading zeros.
     */

    /**
     * uuid: 7c82f8b7-e347-48ee-8a22-f672323324d4
     */
    #[TestDox('Finds the largest product if span equals length')]
    public function testFindsTheLargestProductIfSpanEqualsLength(): void
    {
        $series = new Series('29');

        $this->assertSame(18, $series->largestProduct(2));
    }

    /**
     * uuid: 88523f65-21ba-4458-a76a-b4aaf6e4cb5e
     */
    #[TestDox('Can find the largest product of 2 with numbers in order')]
    public function testCanFindTheLargestProductOf2WithNumbersInOrder(): void
    {
        $series = new Series('0123456789');

        $this->assertSame(72, $series->largestProduct(2));
    }

    /**
     * uuid: f1376b48-1157-419d-92c2-1d7e36a70b8a
     */
    #[TestDox('Can find the largest product of 2')]
    public function testCanFindTheLargestProductOf2(): void
    {
        $series = new Series('576802143');

        $this->assertSame(48, $series->largestProduct(2));
    }

    /**
     * uuid: 46356a67-7e02-489e-8fea-321c2fa7b4a4
     */
    #[TestDox('Can find the largest product of 3 with numbers in order')]
    public function testCanFindTheLargestProductOf3WithNumbersInOrder(): void
    {
        $series = new Series('0123456789');

        $this->assertSame(504, $series->largestProduct(3));
    }

    /**
     * uuid: a2dcb54b-2b8f-4993-92dd-5ce56dece64a
     */
    #[TestDox('Can find the largest product of 3')]
    public function testCanFindTheLargestProductOf3(): void
    {
        $series = new Series('1027839564');

        $this->assertSame(270, $series->largestProduct(3));
    }

    /**
     * uuid: 673210a3-33cd-4708-940b-c482d7a88f9d
     */
    #[TestDox('Can find the largest product of 5 with numbers in order')]
    public function testCanFindTheLargestProductOf5WithNumbersInOrder(): void
    {
        $series = new Series('0123456789');

        $this->assertSame(15120, $series->largestProduct(5));
    }

    /**
     * uuid: 02acd5a6-3bbf-46df-8282-8b313a80a7c9
     */
    #[TestDox('Can get the largest product of a big number')]
    public function testCanGetTheLargestProductOfABigNumber(): void
    {
        $series = new Series('73167176531330624919225119674426574742355349194934');

        $this->assertSame(23520, $series->largestProduct(6));
    }

    /**
     * uuid: 76dcc407-21e9-424c-a98e-609f269622b5
     */
    #[TestDox('Reports zero if the only digits are zero')]
    public function testReportsZeroIfTheOnlyDigitsAreZero(): void
    {
        $series = new Series('0000');

        $this->assertSame(0, $series->largestProduct(2));
    }

    /**
     * uuid: 6ef0df9f-52d4-4a5d-b210-f6fae5f20e19
     */
    #[TestDox('Reports zero if all spans include zero')]
    public function testReportsZeroIfAllSpansIncludeZero(): void
    {
        $series = new Series('99099');

        $this->assertSame(0, $series->largestProduct(3));
    }

    /**
     * uuid: 0ae1ce53-d9ba-41bb-827f-2fceb64f058b
     */
    #[TestDox('Rejects span longer than string length')]
    public function testRejectsSpanLongerThanStringLength(): void
    {
        $this->expectException(InvalidArgumentException::class);
        // Reason: 'span must not exceed string length'

        $series = new Series('123');
        $series->largestProduct(4);
    }

    /**
     * uuid: 06bc8b90-0c51-4c54-ac22-3ec3893a079e
     */
    #[TestDox('Reports 1 for empty string and empty product (0 span)')]
    public function testReports1ForEmptyStringAndEmptyProduct0Span(): void
    {
        $series = new Series('');

        $this->assertSame(1, $series->largestProduct(0));
    }

    /**
     * uuid: 3ec0d92e-f2e2-4090-a380-70afee02f4c0
     */
    #[TestDox('Reports 1 for nonempty string and empty product (0 span)')]
    public function testReports1ForNonemptyStringAndEmptyProduct0Span(): void
    {
        $series = new Series('123');

        $this->assertSame(1, $series->largestProduct(0));
    }

    /**
     * uuid: 6cf66098-a6af-4223-aab1-26aeeefc7402
     */
    #[TestDox('Rejects empty string and nonzero span')]
    public function testRejectsEmptyStringAndNonzeroSpan(): void
    {
        $this->expectException(InvalidArgumentException::class);
        // Reason: 'span must not exceed string length'

        $series = new Series('');
        $series->largestProduct(1);
    }

    /**
     * uuid: 7a38f2d6-3c35-45f6-8d6f-12e6e32d4d74
     */
    #[TestDox('Rejects invalid character in digits')]
    public function testRejectsInvalidCharacterInDigits(): void
    {
        $this->expectException(InvalidArgumentException::class);
        // Reason: 'digits input must only contain digits'

        $series = new Series('1234a5');
        $series->largestProduct(2);
    }

    /**
     * uuid: c859f34a-9bfe-4897-9c2f-6d7f8598e7f0
     */
    #[TestDox('Rejects negative span')]
    public function testRejectsNegativeSpan(): void
    {
        $this->expectException(InvalidArgumentException::class);
        // Reason: 'span must not be negative'

        $series = new Series('12345');
        $series->largestProduct(-1);
    }
}
