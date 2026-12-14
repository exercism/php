<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * Calculate the value of scrabble score for a given word.
 */
class ScrabbleScoreTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'ScrabbleScore.php';
    }

    /**
     * uuid: f46cda29-1ca5-4ef2-bd45-388a767e3db2
     */
    #[TestDox('Lowercase letter')]
    public function testLowercaseLetter(): void
    {
        $this->assertEquals(
            1,
            score('a')
        );
    }

    /**
     * uuid: f7794b49-f13e-45d1-a933-4e48459b2201
     */
    #[TestDox('Uppercase letter')]
    public function testUppercaseLetter(): void
    {
        $this->assertEquals(
            1,
            score('A')
        );
    }

    /**
     * uuid: eaba9c76-f9fa-49c9-a1b0-d1ba3a5b31fa
     */
    #[TestDox('Valuable letter')]
    public function testValuableLetter(): void
    {
        $this->assertEquals(
            4,
            score('f')
        );
    }

    /**
     * uuid: f3c8c94e-bb48-4da2-b09f-e832e103151e
     */
    #[TestDox('Short word')]
    public function testShortWord(): void
    {
        $this->assertEquals(
            2,
            score('at')
        );
    }

    /**
     * uuid: 71e3d8fa-900d-4548-930e-68e7067c4615
     */
    #[TestDox('Short, valuable word')]
    public function testShortValuableWord(): void
    {
        $this->assertEquals(
            12,
            score('zoo')
        );
    }

    /**
     * uuid: d3088ad9-570c-4b51-8764-c75d5a430e99
     */
    #[TestDox('Medium word')]
    public function testMediumWord(): void
    {
        $this->assertEquals(
            6,
            score('street')
        );
    }

    /**
     * uuid: fa20c572-ad86-400a-8511-64512daac352
     */
    #[TestDox('Medium, valuable word')]
    public function testMediumValuableWord(): void
    {
        $this->assertEquals(
            22,
            score('quirky')
        );
    }

    /**
     * uuid: 9336f0ba-9c2b-4fa0-bd1c-2e2d328cf967
     */
    #[TestDox('Long, mixed-case word')]
    public function testLongMixedCaseWord(): void
    {
        $this->assertEquals(
            41,
            score('OxyphenButazone')
        );
    }

    /**
     * uuid: 1e34e2c3-e444-4ea7-b598-3c2b46fd2c10
     */
    #[TestDox('English-like word')]
    public function testEnglishLikeWord(): void
    {
        $this->assertEquals(
            8,
            score('pinata')
        );
    }

    /**
     * uuid: 4efe3169-b3b6-4334-8bae-ff4ef24a7e4f
     */
    #[TestDox('Empty input')]
    public function testEmptyInput(): void
    {
        $this->assertEquals(
            0,
            score('')
        );
    }

    /**
     * uuid: 3b305c1c-f260-4e15-a5b5-cb7d3ea7c3d7
     */
    #[TestDox('Entire alphabet available')]
    public function testEntireAlphabetAvailable(): void
    {
        $this->assertEquals(
            87,
            score('abcdefghijklmnopqrstuvwxyz')
        );
    }
}
