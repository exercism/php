<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class KnapsackTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Knapsack.php';
    }

    /**
     * uuid: 3993a824-c20e-493d-b3c9-ee8a7753ee59
     */
    #[TestDox('No items')]
    public function testNoItems(): void
    {
        $knapsack = new Knapsack();
        $this->assertEquals(
            0,
            $knapsack->getMaximumValue(100, [])
        );
    }

    /**
     * uuid: 1d39e98c-6249-4a8b-912f-87cb12e506b0
     */
    #[TestDox('One item, too heavy')]
    public function testOneItemTooHeavy(): void
    {
        $knapsack = new Knapsack();
        $this->assertEquals(
            0,
            $knapsack->getMaximumValue(10, [
                ['weight' => 100, 'value' => 1],
            ])
        );
    }

    /**
     * uuid: 833ea310-6323-44f2-9d27-a278740ffbd8
     */
    #[TestDox('Five items (cannot be greedy by weight)')]
    public function testFiveItemsCannotBeGreedyByWeight(): void
    {
        $knapsack = new Knapsack();
        $this->assertEquals(
            21,
            $knapsack->getMaximumValue(10, [
                ['weight' => 2, 'value' => 5],
                ['weight' => 2, 'value' => 5],
                ['weight' => 2, 'value' => 5],
                ['weight' => 2, 'value' => 5],
                ['weight' => 10, 'value' => 21],
            ])
        );
    }

    /**
     * uuid: 277cdc52-f835-4c7d-872b-bff17bab2456
     */
    #[TestDox('Five items (cannot be greedy by value)')]
    public function testFiveItemsCannotBeGreedyByValue(): void
    {
        $knapsack = new Knapsack();
        $this->assertEquals(
            80,
            $knapsack->getMaximumValue(10, [
                ['weight' => 2, 'value' => 20],
                ['weight' => 2, 'value' => 20],
                ['weight' => 2, 'value' => 20],
                ['weight' => 2, 'value' => 20],
                ['weight' => 10, 'value' => 50],
            ])
        );
    }

    /**
     * uuid: 81d8e679-442b-4f7a-8a59-7278083916c9
     */
    #[TestDox('Example knapsack')]
    public function testExampleKnapsack(): void
    {
        $knapsack = new Knapsack();
        $this->assertEquals(
            90,
            $knapsack->getMaximumValue(10, [
                ['weight' => 5, 'value' => 10],
                ['weight' => 4, 'value' => 40],
                ['weight' => 6, 'value' => 30],
                ['weight' => 4, 'value' => 50],
            ])
        );
    }

    /**
     * uuid: f23a2449-d67c-4c26-bf3e-cde020f27ecc
     */
    #[TestDox('8 items')]
    public function test8Items(): void
    {
        $knapsack = new Knapsack();
        $this->assertEquals(
            900,
            $knapsack->getMaximumValue(104, [
                ['weight' => 25, 'value' => 350],
                ['weight' => 35, 'value' => 400],
                ['weight' => 45, 'value' => 450],
                ['weight' => 5, 'value' => 20],
                ['weight' => 25, 'value' => 70],
                ['weight' => 3, 'value' => 8],
                ['weight' => 2, 'value' => 5],
                ['weight' => 2, 'value' => 5],
            ])
        );
    }

    /**
     * uuid: 7c682ae9-c385-4241-a197-d2fa02c81a11
     */
    #[TestDox('15 items')]
    public function test15Items(): void
    {
        $knapsack = new Knapsack();
        $this->assertEquals(
            1458,
            $knapsack->getMaximumValue(750, [
                ['weight' => 70, 'value' => 135],
                ['weight' => 73, 'value' => 139],
                ['weight' => 77, 'value' => 149],
                ['weight' => 80, 'value' => 150],
                ['weight' => 82, 'value' => 156],
                ['weight' => 87, 'value' => 163],
                ['weight' => 90, 'value' => 173],
                ['weight' => 94, 'value' => 184],
                ['weight' => 98, 'value' => 192],
                ['weight' => 106, 'value' => 201],
                ['weight' => 110, 'value' => 210],
                ['weight' => 113, 'value' => 214],
                ['weight' => 115, 'value' => 221],
                ['weight' => 118, 'value' => 229],
                ['weight' => 120, 'value' => 240],
            ])
        );
    }
}
