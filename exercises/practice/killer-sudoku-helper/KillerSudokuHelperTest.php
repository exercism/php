<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class KillerSudokuHelperTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'KillerSudokuHelper.php';
    }

    /**
     * uuid: 2aaa8f13-11b5-4054-b95c-a906e4d79fb6
     */
    #[TestDox('Trivial 1-digit cages -> 1')]
    public function testTrivial1DigitCages1(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [1],
            ],
            $killerSudokuHelper->combinations(1, 1, [])
        );
    }

    /**
     * uuid: 4645da19-9fdd-4087-a910-a6ed66823563
     */
    #[TestDox('Trivial 1-digit cages -> 2')]
    public function testTrivial1DigitCages2(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [2],
            ],
            $killerSudokuHelper->combinations(2, 1, [])
        );
    }

    /**
     * uuid: 07cfc704-f8aa-41b2-8f9a-cbefb674cb48
     */
    #[TestDox('Trivial 1-digit cages -> 3')]
    public function testTrivial1DigitCages3(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [3],
            ],
            $killerSudokuHelper->combinations(3, 1, [])
        );
    }

    /**
     * uuid: 22b8b2ba-c4fd-40b3-b1bf-40aa5e7b5f24
     */
    #[TestDox('Trivial 1-digit cages -> 4')]
    public function testTrivial1DigitCages4(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [4],
            ],
            $killerSudokuHelper->combinations(4, 1, [])
        );
    }

    /**
     * uuid: b75d16e2-ff9b-464d-8578-71f73094cea7
     */
    #[TestDox('Trivial 1-digit cages -> 5')]
    public function testTrivial1DigitCages5(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [5],
            ],
            $killerSudokuHelper->combinations(5, 1, [])
        );
    }

    /**
     * uuid: bcbf5afc-4c89-4ff6-9357-07ab4d42788f
     */
    #[TestDox('Trivial 1-digit cages -> 6')]
    public function testTrivial1DigitCages6(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [6],
            ],
            $killerSudokuHelper->combinations(6, 1, [])
        );
    }

    /**
     * uuid: 511b3bf8-186f-4e35-844f-c804d86f4a7a
     */
    #[TestDox('Trivial 1-digit cages -> 7')]
    public function testTrivial1DigitCages7(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [7],
            ],
            $killerSudokuHelper->combinations(7, 1, [])
        );
    }

    /**
     * uuid: bd09a60d-3aca-43bd-b6aa-6ccad01bedda
     */
    #[TestDox('Trivial 1-digit cages -> 8')]
    public function testTrivial1DigitCages8(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [8],
            ],
            $killerSudokuHelper->combinations(8, 1, [])
        );
    }

    /**
     * uuid: 9b539f27-44ea-4ff8-bd3d-c7e136bee677
     */
    #[TestDox('Trivial 1-digit cages -> 9')]
    public function testTrivial1DigitCages9(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [9],
            ],
            $killerSudokuHelper->combinations(9, 1, [])
        );
    }

    /**
     * uuid: 0a8b2078-b3a4-4dbd-be0d-b180f503d5c3
     */
    #[TestDox('Cage with sum 45 contains all digits 1:9')]
    public function testCageWithSum45ContainsAllDigits19(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [1, 2, 3, 4, 5, 6, 7, 8, 9],
            ],
            $killerSudokuHelper->combinations(45, 9, [])
        );
    }

    /**
     * uuid: 2635d7c9-c716-4da1-84f1-c96e03900142
     */
    #[TestDox('Cage with only 1 possible combination')]
    public function testCageWithOnly1PossibleCombination(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [1, 2, 4],
            ],
            $killerSudokuHelper->combinations(7, 3, [])
        );
    }

    /**
     * uuid: a5bde743-e3a2-4a0c-8aac-e64fceea4228
     */
    #[TestDox('Cage with several combinations')]
    public function testCageWithSeveralCombinations(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [1, 9],
                [2, 8],
                [3, 7],
                [4, 6],
            ],
            $killerSudokuHelper->combinations(10, 2, [])
        );
    }

    /**
     * uuid: dfbf411c-737d-465a-a873-ca556360c274
     */
    #[TestDox('Cage with several combinations that is restricted')]
    public function testCageWithSeveralCombinationsThatIsRestricted(): void
    {
        $killerSudokuHelper = new KillerSudokuHelper();

        $this->assertSame(
            [
                [2, 8],
                [3, 7],
            ],
            $killerSudokuHelper->combinations(10, 2, [1, 4])
        );
    }
}
