<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class DifferenceOfSquaresTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'DifferenceOfSquares.php';
    }

    /**
     * uuid: e46c542b-31fc-4506-bcae-6b62b3268537
     */
    #[TestDox('Square of sum 1')]
    public function testSquareOfSum1(): void
    {
        $this->assertEquals(
            1,
            squareOfSum(1)
        );
    }

    /**
     * uuid: 9b3f96cb-638d-41ee-99b7-b4f9c0622948
     */
    #[TestDox('Square of sum 5')]
    public function testSquareOfSum5(): void
    {
        $this->assertEquals(
            225,
            squareOfSum(5)
        );
    }

    /**
     * uuid: 54ba043f-3c35-4d43-86ff-3a41625d5e86
     */
    #[TestDox('Square of sum 100')]
    public function testSquareOfSum100(): void
    {
        $this->assertEquals(
            25502500,
            squareOfSum(100)
        );
    }

    /**
     * uuid: 01d84507-b03e-4238-9395-dd61d03074b5
     */
    #[TestDox('Sum of squares 1')]
    public function testSumOfSquares1(): void
    {
        $this->assertEquals(
            1,
            sumOfSquares(1)
        );
    }

    /**
     * uuid: c93900cd-8cc2-4ca4-917b-dd3027023499
     */
    #[TestDox('Sum of squares 5')]
    public function testSumOfSquares5(): void
    {
        $this->assertEquals(
            55,
            sumOfSquares(5)
        );
    }

    /**
     * uuid: 94807386-73e4-4d9e-8dec-69eb135b19e4
     */
    #[TestDox('Sum of squares 100')]
    public function testSumOfSquares100(): void
    {
        $this->assertEquals(
            338350,
            sumOfSquares(100)
        );
    }

    /**
     * uuid: 44f72ae6-31a7-437f-858d-2c0837adabb6
     */
    #[TestDox('Difference of squares 1')]
    public function testDifferenceOfSquares1(): void
    {
        $this->assertEquals(
            0,
            difference(1)
        );
    }

    /**
     * uuid: 005cb2bf-a0c8-46f3-ae25-924029f8b00b
     */
    #[TestDox('Difference of squares 5')]
    public function testDifferenceOfSquares5(): void
    {
        $this->assertEquals(
            170,
            difference(5)
        );
    }

    /**
     * uuid: b1bf19de-9a16-41c0-a62b-1f02ecc0b036
     */
    #[TestDox('Difference of squares 100')]
    public function testDifferenceOfSquares100(): void
    {
        $this->assertEquals(
            25164150,
            difference(100)
        );
    }
}
