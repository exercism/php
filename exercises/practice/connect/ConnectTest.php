<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class ConnectTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Connect.php';
    }

    /**
     * uuid: 6eff0df4-3e92-478d-9b54-d3e8b354db56
     */
    #[TestDox('An empty board has no winner')]
    public function testAnEmptyBoardHasNoWinner(): void
    {
        $lines = [
            '. . . . .',
            ' . . . . .',
            '  . . . . .',
            '   . . . . .',
            '    . . . . .',
        ];

        $this->assertSame(null, winner($lines));
    }

    /**
     * uuid: 298b94c0-b46d-45d8-b34b-0fa2ea71f0a4
     */
    #[TestDox('X can win on a 1x1 board')]
    public function testXCanWinOnA1x1Board(): void
    {
        $lines = [
            'X',
        ];

        $this->assertSame('black', winner($lines));
    }

    /**
     * uuid: 763bbae0-cb8f-4f28-bc21-5be16a5722dc
     */
    #[TestDox('O can win on a 1x1 board')]
    public function testOCanWinOnA1x1Board(): void
    {
        $lines = [
            'O',
        ];

        $this->assertSame('white', winner($lines));
    }

    /**
     * uuid: 819fde60-9ae2-485e-a024-cbb8ea68751b
     */
    #[TestDox('Only edges does not make a winner')]
    public function testOnlyEdgesDoesNotMakeAWinner(): void
    {
        $lines = [
            'O O O X',
            ' X . . X',
            '  X . . X',
            '   X O O O',
        ];

        $this->assertSame(null, winner($lines));
    }

    /**
     * uuid: 2c56a0d5-9528-41e5-b92b-499dfe08506c
     */
    #[TestDox('Illegal diagonal does not make a winner')]
    public function testIllegalDiagonalDoesNotMakeAWinner(): void
    {
        $lines = [
            'X O . .',
            ' O X X X',
            '  O X O .',
            '   . O X .',
            '    X X O O',
        ];

        $this->assertSame(null, winner($lines));
    }

    /**
     * uuid: 41cce3ef-43ca-4963-970a-c05d39aa1cc1
     */
    #[TestDox('Nobody wins crossing adjacent angles')]
    public function testNobodyWinsCrossingAdjacentAngles(): void
    {
        $lines = [
            'X . . .',
            ' . X O .',
            '  O . X O',
            '   . O . X',
            '    . . O .',
        ];

        $this->assertSame(null, winner($lines));
    }

    /**
     * uuid: cd61c143-92f6-4a8d-84d9-cb2b359e226b
     */
    #[TestDox('X wins crossing from left to right')]
    public function testXWinsCrossingFromLeftToRight(): void
    {
        $lines = [
            '. O . .',
            ' O X X X',
            '  O X O .',
            '   X X O X',
            '    . O X .',
        ];

        $this->assertSame('black', winner($lines));
    }

    /**
     * uuid: 495e33ed-30a9-4012-b46e-d7c4d5fe13c3
     */
    #[TestDox('X wins with left-hand dead end fork')]
    public function testXWinsWithLeftHandDeadEndFork(): void
    {
        $lines = [
            '. . X .',
            ' X X . .',
            '  . X X X',
            '   O O O O',
        ];

        $this->assertSame('black', winner($lines));
    }

    /**
     * uuid: ab167ab0-4a98-4d0f-a1c0-e1cddddc3d58
     */
    #[TestDox('X wins with right-hand dead end fork')]
    public function testXWinsWithRightHandDeadEndFork(): void
    {
        $lines = [
            '. . X X',
            ' X X . .',
            '  . X X .',
            '   O O O O',
        ];

        $this->assertSame('black', winner($lines));
    }

    /**
     * uuid: 73d1eda6-16ab-4460-9904-b5f5dd401d0b
     */
    #[TestDox('O wins crossing from top to bottom')]
    public function testOWinsCrossingFromTopToBottom(): void
    {
        $lines = [
            '. O . .',
            ' O X X X',
            '  O O O .',
            '   X X O X',
            '    . O X .',
        ];

        $this->assertSame('white', winner($lines));
    }

    /**
     * uuid: c3a2a550-944a-4637-8b3f-1e1bf1340a3d
     */
    #[TestDox('X wins using a convoluted path')]
    public function testXWinsUsingAConvolutedPath(): void
    {
        $lines = [
            '. X X . .',
            ' X . X . X',
            '  . X . X .',
            '   . X X . .',
            '    O O O O O',
        ];

        $this->assertSame('black', winner($lines));
    }

    /**
     * uuid: 17e76fa8-f731-4db7-92ad-ed2a285d31f3
     */
    #[TestDox('X wins using a spiral path')]
    public function testXWinsUsingASpiralPath(): void
    {
        $lines = [
            'O X X X X X X X X',
            ' O X O O O O O O O',
            '  O X O X X X X X O',
            '   O X O X O O O X O',
            '    O X O X X X O X O',
            '     O X O O O X O X O',
            '      O X X X X X O X O',
            '       O O O O O O O X O',
            '        X X X X X X X X O',
        ];

        $this->assertSame('black', winner($lines));
    }
}
