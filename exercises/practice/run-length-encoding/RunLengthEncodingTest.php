<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class RunLengthEncodingTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'RunLengthEncoding.php';
    }

    /**
     * uuid: ad53b61b-6ffc-422f-81a6-61f7df92a231
     */
    #[TestDox('Run-length encode a string -> Empty string')]
    public function testRunLengthEncodeAStringEmptyString(): void
    {
        $this->assertSame(
            '',
            encode('')
        );
    }

    /**
     * uuid: 52012823-b7e6-4277-893c-5b96d42f82de
     */
    #[TestDox('Run-length encode a string -> Single characters only are encoded without count')]
    public function testRunLengthEncodeAStringSingleCharactersOnlyAreEncodedWithoutCount(): void
    {
        $this->assertSame(
            'XYZ',
            encode('XYZ')
        );
    }

    /**
     * uuid: b7868492-7e3a-415f-8da3-d88f51f80409
     */
    #[TestDox('Run-length encode a string -> String with no single characters')]
    public function testRunLengthEncodeAStringStringWithNoSingleCharacters(): void
    {
        $this->assertSame(
            '2A3B4C',
            encode('AABBBCCCC')
        );
    }

    /**
     * uuid: 859b822b-6e9f-44d6-9c46-6091ee6ae358
     */
    #[TestDox('Run-length encode a string -> Single characters mixed with repeated characters')]
    public function testRunLengthEncodeAStringSingleCharactersMixedWithRepeatedCharacters(): void
    {
        $this->assertSame(
            '12WB12W3B24WB',
            encode('WWWWWWWWWWWWBWWWWWWWWWWWWBBBWWWWWWWWWWWWWWWWWWWWWWWWB')
        );
    }

    /**
     * uuid: 1b34de62-e152-47be-bc88-469746df63b3
     */
    #[TestDox('Run-length encode a string -> Multiple whitespace mixed in string')]
    public function testRunLengthEncodeAStringMultipleWhitespaceMixedInString(): void
    {
        $this->assertSame(
            '2 hs2q q2w2 ',
            encode('  hsqq qww  ')
        );
    }

    /**
     * uuid: abf176e2-3fbd-40ad-bb2f-2dd6d4df721a
     */
    #[TestDox('Run-length encode a string -> Lowercase characters')]
    public function testRunLengthEncodeAStringLowercaseCharacters(): void
    {
        $this->assertSame(
            '2a3b4c',
            encode('aabbbcccc')
        );
    }

    /**
     * uuid: 7ec5c390-f03c-4acf-ac29-5f65861cdeb5
     */
    #[TestDox('Run-length decode a string -> Empty string')]
    public function testRunLengthDecodeAStringEmptyString(): void
    {
        $this->assertSame(
            '',
            decode('')
        );
    }

    /**
     * uuid: ad23f455-1ac2-4b0e-87d0-b85b10696098
     */
    #[TestDox('Run-length decode a string -> Single characters only')]
    public function testRunLengthDecodeAStringSingleCharactersOnly(): void
    {
        $this->assertSame(
            'XYZ',
            decode('XYZ')
        );
    }

    /**
     * uuid: 21e37583-5a20-4a0e-826c-3dee2c375f54
     */
    #[TestDox('Run-length decode a string -> String with no single characters')]
    public function testRunLengthDecodeAStringStringWithNoSingleCharacters(): void
    {
        $this->assertSame(
            'AABBBCCCC',
            decode('2A3B4C')
        );
    }

    /**
     * uuid: 1389ad09-c3a8-4813-9324-99363fba429c
     */
    #[TestDox('Run-length decode a string -> Single characters with repeated characters')]
    public function testRunLengthDecodeAStringSingleCharactersWithRepeatedCharacters(): void
    {
        $this->assertSame(
            'WWWWWWWWWWWWBWWWWWWWWWWWWBBBWWWWWWWWWWWWWWWWWWWWWWWWB',
            decode('12WB12W3B24WB')
        );
    }

    /**
     * uuid: 3f8e3c51-6aca-4670-b86c-a213bf4706b0
     */
    #[TestDox('Run-length decode a string -> Multiple whitespace mixed in string')]
    public function testRunLengthDecodeAStringMultipleWhitespaceMixedInString(): void
    {
        $this->assertSame(
            '  hsqq qww  ',
            decode('2 hs2q q2w2 ')
        );
    }

    /**
     * uuid: 29f721de-9aad-435f-ba37-7662df4fb551
     */
    #[TestDox('Run-length decode a string -> Lowercase string')]
    public function testRunLengthDecodeAStringLowercaseString(): void
    {
        $this->assertSame(
            'aabbbcccc',
            decode('2a3b4c')
        );
    }

    /**
     * uuid: 2a762efd-8695-4e04-b0d6-9736899fbc16
     */
    #[TestDox('Encode and then decode -> Encode followed by decode gives original string')]
    public function testEncodeAndThenDecodeEncodeFollowedByDecodeGivesOriginalString(): void
    {
        $this->assertSame(
            'zzz ZZ  zZ',
            decode(encode('zzz ZZ  zZ'))
        );
    }
}
