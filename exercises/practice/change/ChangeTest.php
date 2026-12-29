<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class ChangeTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Change.php';
    }

    /**
     * uuid: d0ebd0e1-9d27-4609-a654-df5c0ba1d83a
     */
    #[TestDox('Change for 1 cent')]
    public function testChangeFor1Cent(): void
    {
        $this->assertEquals(
            [1],
            findFewestCoins([1, 5, 10, 25], 1)
        );
    }

    /**
     * uuid: 36887bea-7f92-4a9c-b0cc-c0e886b3ecc8
     */
    #[TestDox('Single coin change')]
    public function testSingleCoinChange(): void
    {
        $this->assertEquals(
            [25],
            findFewestCoins([1, 5, 10, 25, 100], 25)
        );
    }

    /**
     * uuid: cef21ccc-0811-4e6e-af44-f011e7eab6c6
     */
    #[TestDox('Multiple coin change')]
    public function testMultipleCoinChange(): void
    {
        $this->assertEquals(
            [5, 10],
            findFewestCoins([1, 5, 10, 25, 100], 15)
        );
    }

    /**
     * uuid: d60952bc-0c1a-4571-bf0c-41be72690cb3
     */
    #[TestDox('Change with Lilliputian Coins')]
    public function testChangeWithLilliputianCoins(): void
    {
        $this->assertEquals(
            [4, 4, 15],
            findFewestCoins([1, 4, 15, 20, 50], 23)
        );
    }

    /**
     * uuid: 408390b9-fafa-4bb9-b608-ffe6036edb6c
     */
    #[TestDox('Change with Lower Elbonia Coins')]
    public function testChangeWithLowerElboniaCoins(): void
    {
        $this->assertEquals(
            [21, 21, 21],
            findFewestCoins([1, 5, 10, 21, 25], 63)
        );
    }

    /**
     * uuid: 7421a4cb-1c48-4bf9-99c7-7f049689132f
     */
    #[TestDox('Large target values')]
    public function testLargeTargetValues(): void
    {
        $this->assertEquals(
            [2, 2, 5, 20, 20, 50, 100, 100, 100, 100, 100, 100, 100, 100, 100],
            findFewestCoins([1, 2, 5, 10, 20, 50, 100], 999)
        );
    }

    /**
     * uuid: f79d2e9b-0ae3-4d6a-bb58-dc978b0dba28
     */
    #[TestDox('Possible change without unit coins available')]
    public function testPossibleChangeWithoutUnitCoinsAvailable(): void
    {
        $this->assertEquals(
            [2, 2, 2, 5, 10],
            findFewestCoins([2, 5, 10, 20, 50], 21)
        );
    }

    /**
     * uuid: 9a166411-d35d-4f7f-a007-6724ac266178
     */
    #[TestDox('Another possible change without unit coins available')]
    public function testAnotherPossibleChangeWithoutUnitCoinsAvailable(): void
    {
        $this->assertEquals(
            [4, 4, 4, 5, 5, 5],
            findFewestCoins([4, 5], 27)
        );
    }

    /**
     * uuid: ce0f80d5-51c3-469d-818c-3e69dbd25f75
     */
    #[TestDox('A greedy approach is not optimal')]
    public function testAGreedyApproachIsNotOptimal(): void
    {
        $this->assertEquals(
            [10, 10],
            findFewestCoins([1, 10, 11], 20)
        );
    }

    /**
     * uuid: bbbcc154-e9e9-4209-a4db-dd6d81ec26bb
     */
    #[TestDox('No coins make 0 change')]
    public function testNoCoinsMake0Change(): void
    {
        $this->assertEquals(
            [],
            findFewestCoins([1, 5, 10, 21, 25], 0)
        );
    }

    /**
     * uuid: c8b81d5a-49bd-4b61-af73-8ee5383a2ce1
     */
    #[TestDox('Error testing for change smaller than the smallest of coins')]
    public function testErrorTestingForChangeSmallerThanTheSmallestOfCoins(): void
    {
        $this->expectException(InvalidArgumentException::class);
        // Reason: "can't make target with given coins"

        findFewestCoins([5, 10], 3);
    }

    /**
     * uuid: 3c43e3e4-63f9-46ac-9476-a67516e98f68
     */
    #[TestDox('Error if no combination can add up to target')]
    public function testErrorIfNoCombinationCanAddUpToTarget(): void
    {
        $this->expectException(InvalidArgumentException::class);
        // Reason: "can't make target with given coins"

        findFewestCoins([5, 10], 94);
    }

    /**
     * uuid: 8fe1f076-9b2d-4f44-89fe-8a6ccd63c8f3
     */
    #[TestDox('Cannot find negative change values')]
    public function testCannotFindNegativeChangeValues(): void
    {
        $this->expectException(InvalidArgumentException::class);
        // Reason: "target can't be negative"

        findFewestCoins([1, 2, 5], -5);
    }
}
