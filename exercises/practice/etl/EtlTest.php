<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class EtlTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Etl.php';
    }

    /**
     * uuid: 78a7a9f9-4490-4a47-8ee9-5a38bb47d28f
     */
    #[TestDox('Single letter')]
    public function testSingleLetter(): void
    {
        $this->assertEquals(
            ['a' => 1],
            transform([1 => ['A']])
        );
    }

    /**
     * uuid: 60dbd000-451d-44c7-bdbb-97c73ac1f497
     */
    #[TestDox('Single score with multiple letters')]
    public function testSingleScoreWithMultipleLetters(): void
    {
        $this->assertEquals(
            [
                'a' => 1,
                'e' => 1,
                'i' => 1,
                'o' => 1,
                'u' => 1,
            ],
            transform([1 => ['A', 'E', 'I', 'O', 'U']])
        );
    }

    /**
     * uuid: f5c5de0c-301f-4fdd-a0e5-df97d4214f54
     */
    #[TestDox('Multiple scores with multiple letters')]
    public function testMultipleScoresWithMultipleLetters(): void
    {
        $this->assertEquals(
            ['a' => 1, 'd' => 2, 'e' => 1, 'g' => 2],
            transform([1 => ['A', 'E'], 2 => ['D', 'G']])
        );
    }

    /**
     * uuid: 5db8ea89-ecb4-4dcd-902f-2b418cc87b9d
     */
    #[TestDox('Multiple scores with differing numbers of letters')]
    public function testMultipleScoresWithDifferingNumbersOfLetters(): void
    {
        $this->assertEquals(
            [
                'a' => 1,
                'b' => 3,
                'c' => 3,
                'd' => 2,
                'e' => 1,
                'f' => 4,
                'g' => 2,
                'h' => 4,
                'i' => 1,
                'j' => 8,
                'k' => 5,
                'l' => 1,
                'm' => 3,
                'n' => 1,
                'o' => 1,
                'p' => 3,
                'q' => 10,
                'r' => 1,
                's' => 1,
                't' => 1,
                'u' => 1,
                'v' => 4,
                'w' => 4,
                'x' => 8,
                'y' => 4,
                'z' => 10,
            ],
            transform([
                1 => [
                    'A',
                    'E',
                    'I',
                    'O',
                    'U',
                    'L',
                    'N',
                    'R',
                    'S',
                    'T',
                ],
                2 => ['D', 'G'],
                3 => ['B', 'C', 'M', 'P'],
                4 => ['F', 'H', 'V', 'W', 'Y'],
                5 => ['K'],
                8 => ['J', 'X'],
                10 => ['Q', 'Z'],
            ])
        );
    }
}
