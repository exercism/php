<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class FlattenArrayTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'FlattenArray.php';
    }

    /**
     * uuid: 8c71dabd-da60-422d-a290-4a571471fb14
     */
    #[TestDox('Empty')]
    public function testEmpty(): void
    {
        $this->assertEquals(
            [],
            flatten([])
        );
    }

    /**
     * uuid: d268b919-963c-442d-9f07-82b93f1b518c
     */
    #[TestDox('No nesting')]
    public function testNoNesting(): void
    {
        $this->assertEquals(
            [0, 1, 2],
            flatten([0, 1, 2])
        );
    }

    /**
     * uuid: 3f15bede-c856-479e-bb71-1684b20c6a30
     */
    #[TestDox('Flattens a nested array')]
    public function testFlattensANestedArray(): void
    {
        $this->assertEquals(
            [],
            flatten([[[]]])
        );
    }

    /**
     * uuid: c84440cc-bb3a-48a6-862c-94cf23f2815d
     */
    #[TestDox('Flattens array with just integers present')]
    public function testFlattensArrayWithJustIntegersPresent(): void
    {
        $this->assertEquals(
            [1, 2, 3, 4, 5, 6, 7, 8],
            flatten([1, [2, 3, 4, 5, 6, 7], 8])
        );
    }

    /**
     * uuid: d3d99d39-6be5-44f5-a31d-6037d92ba34f
     */
    #[TestDox('5 level nesting')]
    public function test5LevelNesting(): void
    {
        $this->assertEquals(
            [0, 2, 2, 3, 8, 100, 4, 50, -2],
            flatten([0, 2, [[2, 3], 8, 100, 4, [[[50]]]], -2])
        );
    }

    /**
     * uuid: d572bdba-c127-43ed-bdcd-6222ac83d9f7
     */
    #[TestDox('5 level nesting with multiple nested arrays')]
    public function test5LevelNestingWithMultipleNestedArrays(): void
    {
        $this->assertEquals(
            [1, 2, 3, 4, 5, 6, 7, 8],
            flatten([1, [2, [[3]], [4, [[5]]], 6, 7], 8])
        );
    }

    /**
     * uuid: 0705a8e5-dc86-4cec-8909-150c5e54fa9c
     */
    #[TestDox('Null values are omitted from the final result')]
    public function testNullValuesAreOmittedFromTheFinalResult(): void
    {
        $this->assertEquals(
            [1, 2],
            flatten([1, 2, null])
        );
    }

    /**
     * uuid: bc72da10-5f55-4ada-baf3-50e4da02ec8e
     */
    #[TestDox('Consecutive null values at the front of the array are omitted from the final result')]
    public function testConsecutiveNullValuesAtTheFrontOfTheArrayAreOmittedFromTheFinalResult(): void
    {
        $this->assertEquals(
            [3],
            flatten([null, null, 3])
        );
    }

    /**
     * uuid: 6991836d-0d9b-4703-80a0-3f1f23eb5981
     */
    #[TestDox('Consecutive null values in the middle of the array are omitted from the final result')]
    public function testConsecutiveNullValuesInTheMiddleOfTheArrayAreOmittedFromTheFinalResult(): void
    {
        $this->assertEquals(
            [1, 4],
            flatten([1, null, null, 4])
        );
    }

    /**
     * uuid: dc90a09c-5376-449c-a7b3-c2d20d540069
     */
    #[TestDox('4 level nested array with null values')]
    public function test4LevelNestedArrayWithNullValues(): void
    {
        $this->assertEquals(
            [0, 2, 2, 3, 8, 100, -2],
            flatten([
                0,
                2,
                [[2, 3], 8, [[100]], null, [[null]]],
                -2,
            ])
        );
    }

    /**
     * uuid: 51f5d9af-8f7f-4fb5-a156-69e8282cb275
     */
    #[TestDox('All values in nested array are null')]
    public function testAllValuesInNestedArrayAreNull(): void
    {
        $this->assertEquals(
            [],
            flatten([
                null,
                [[[null]]],
                null,
                null,
                [[null, null], null],
                null,
            ])
        );
    }
}
