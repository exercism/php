<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class BinarySearchTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'BinarySearch.php';
    }

    /**
     * uuid: b55c24a9-a98d-4379-a08c-2adcf8ebeee8
     */
    #[TestDox('Finds a value in an array with one element')]
    public function testFindsAValueInAnArrayWithOneElement(): void
    {
        $this->assertEquals(0, find(6, [6]));
    }

    /**
     * uuid: 73469346-b0a0-4011-89bf-989e443d503d
     */
    #[TestDox('Finds a value in the middle of an array')]
    public function testFindsAValueInTheMiddleOfAnArray(): void
    {
        $this->assertEquals(3, find(6, [1, 3, 4, 6, 8, 9, 11]));
    }

    /**
     * uuid: 327bc482-ab85-424e-a724-fb4658e66ddb
     */
    #[TestDox('Finds a value at the beginning of an array')]
    public function testFindsAValueAtTheBeginningOfAnArray(): void
    {
        $this->assertEquals(0, find(1, [1, 3, 4, 6, 8, 9, 11]));
    }

    /**
     * uuid: f9f94b16-fe5e-472c-85ea-c513804c7d59
     */
    #[TestDox('Finds a value at the end of an array')]
    public function testFindsAValueAtTheEndOfAnArray(): void
    {
        $this->assertEquals(6, find(11, [1, 3, 4, 6, 8, 9, 11]));
    }

    /**
     * uuid: f0068905-26e3-4342-856d-ad153cadb338
     */
    #[TestDox('Finds a value in an array of odd length')]
    public function testFindsAValueInAnArrayOfOddLength(): void
    {
        $this->assertEquals(9, find(144, [1, 3, 5, 8, 13, 21, 34, 55, 89, 144, 233, 377, 634]));
    }

    /**
     * uuid: fc316b12-c8b3-4f5e-9e89-532b3389de8c
     */
    #[TestDox('Finds a value in an array of even length')]
    public function testFindsAValueInAnArrayOfEvenLength(): void
    {
        $this->assertEquals(5, find(21, [1, 3, 5, 8, 13, 21, 34, 55, 89, 144, 233, 377]));
    }

    /**
     * uuid: da7db20a-354f-49f7-a6a1-650a54998aa6
     */
    #[TestDox('Identifies that a value is not included in the array')]
    public function testIdentifiesThatAValueIsNotIncludedInTheArray(): void
    {
        $this->assertEquals(-1, find(7, [1, 3, 4, 6, 8, 9, 11]));
    }

    /**
     * uuid: 95d869ff-3daf-4c79-b622-6e805c675f97
     */
    #[TestDox("A value smaller than the array's smallest value is not found")]
    public function testAValueSmallerThanTheArraySSmallestValueIsNotFound(): void
    {
        $this->assertEquals(-1, find(0, [1, 3, 4, 6, 8, 9, 11]));
    }

    /**
     * uuid: 8b24ef45-6e51-4a94-9eac-c2bf38fdb0ba
     */
    #[TestDox("A value larger than the array's largest value is not found")]
    public function testAValueLargerThanTheArraySLargestValueIsNotFound(): void
    {
        $this->assertEquals(-1, find(13, [1, 3, 4, 6, 8, 9, 11]));
    }

    /**
     * uuid: f439a0fa-cf42-4262-8ad1-64bf41ce566a
     */
    #[TestDox('Nothing is found in an empty array')]
    public function testNothingIsFoundInAnEmptyArray(): void
    {
        $this->assertEquals(-1, find(1, []));
    }

    /**
     * uuid: 2c353967-b56d-40b8-acff-ce43115eed64
     */
    #[TestDox('Nothing is found when the left and right bounds cross')]
    public function testNothingIsFoundWhenTheLeftAndRightBoundsCross(): void
    {
        $this->assertEquals(-1, find(0, [1, 2]));
    }
}
