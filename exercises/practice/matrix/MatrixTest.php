<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class MatrixTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Matrix.php';
    }

    /**
     * uuid: ca733dab-9d85-4065-9ef6-a880a951dafd
     */
    #[TestDox('Extract row from one number matrix')]
    public function testExtractRowFromOneNumberMatrix(): void
    {
        $matrix = new Matrix('1');

        $this->assertSame(
            [1],
            $matrix->getRow(1)
        );
    }

    /**
     * uuid: 5c93ec93-80e1-4268-9fc2-63bc7d23385c
     */
    #[TestDox('Can extract row')]
    public function testCanExtractRow(): void
    {
        $matrix = new Matrix("1 2\n3 4");

        $this->assertSame(
            [3, 4],
            $matrix->getRow(2)
        );
    }

    /**
     * uuid: 2f1aad89-ad0f-4bd2-9919-99a8bff0305a
     */
    #[TestDox('Extract row where numbers have different widths')]
    public function testExtractRowWhereNumbersHaveDifferentWidths(): void
    {
        $matrix = new Matrix("1 2\n10 20");

        $this->assertSame(
            [10, 20],
            $matrix->getRow(2)
        );
    }

    /**
     * uuid: 68f7f6ba-57e2-4e87-82d0-ad09889b5204
     */
    #[TestDox('Can extract row from non-square matrix with no corresponding column')]
    public function testCanExtractRowFromNonSquareMatrixWithNoCorrespondingColumn(): void
    {
        $matrix = new Matrix("1 2 3\n4 5 6\n7 8 9\n8 7 6");

        $this->assertSame(
            [8, 7, 6],
            $matrix->getRow(4)
        );
    }

    /**
     * uuid: e8c74391-c93b-4aed-8bfe-f3c9beb89ebb
     */
    #[TestDox('Extract column from one number matrix')]
    public function testExtractColumnFromOneNumberMatrix(): void
    {
        $matrix = new Matrix('1');

        $this->assertSame(
            [1],
            $matrix->getColumn(1)
        );
    }

    /**
     * uuid: 7136bdbd-b3dc-48c4-a10c-8230976d3727
     */
    #[TestDox('Can extract column')]
    public function testCanExtractColumn(): void
    {
        $matrix = new Matrix("1 2 3\n4 5 6\n7 8 9");

        $this->assertSame(
            [3, 6, 9],
            $matrix->getColumn(3)
        );
    }

    /**
     * uuid: ad64f8d7-bba6-4182-8adf-0c14de3d0eca
     */
    #[TestDox('Can extract column from non-square matrix with no corresponding row')]
    public function testCanExtractColumnFromNonSquareMatrixWithNoCorrespondingRow(): void
    {
        $matrix = new Matrix("1 2 3 4\n5 6 7 8\n9 8 7 6");

        $this->assertSame(
            [4, 8, 6],
            $matrix->getColumn(4)
        );
    }

    /**
     * uuid: 9eddfa5c-8474-440e-ae0a-f018c2a0dd89
     */
    #[TestDox('Extract column where numbers have different widths')]
    public function testExtractColumnWhereNumbersHaveDifferentWidths(): void
    {
        $matrix = new Matrix("89 1903 3\n18 3 1\n9 4 800");

        $this->assertSame(
            [1903, 3, 4],
            $matrix->getColumn(2)
        );
    }
}
