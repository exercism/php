<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class FlowerFieldTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'FlowerField.php';
    }

    /**
     * uuid: 237ff487-467a-47e1-9b01-8a891844f86c
     */
    #[TestDox('No rows')]
    public function testNoRows(): void
    {
        $garden = [];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [],
            $subject->annotate()
        );
    }

    /**
     * uuid: 4b4134ec-e20f-439c-a295-664c38950ba1
     */
    #[TestDox('No columns')]
    public function testNoColumns(): void
    {
        $garden = [
            '',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: d774d054-bbad-4867-88ae-069cbd1c4f92
     */
    #[TestDox('No flowers')]
    public function testNoFlowers(): void
    {
        $garden = [
            '   ',
            '   ',
            '   ',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '   ',
                '   ',
                '   ',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: 225176a0-725e-43cd-aa13-9dced501f16e
     */
    #[TestDox('Garden full of flowers')]
    public function testGardenFullOfFlowers(): void
    {
        $garden = [
            '***',
            '***',
            '***',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '***',
                '***',
                '***',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: 3f345495-f1a5-4132-8411-74bd7ca08c49
     */
    #[TestDox('Flower surrounded by spaces')]
    public function testFlowerSurroundedBySpaces(): void
    {
        $garden = [
            '   ',
            ' * ',
            '   ',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '111',
                '1*1',
                '111',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: 6cb04070-4199-4ef7-a6fa-92f68c660fca
     */
    #[TestDox('Space surrounded by flowers')]
    public function testSpaceSurroundedByFlowers(): void
    {
        $garden = [
            '***',
            '* *',
            '***',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '***',
                '*8*',
                '***',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: 272d2306-9f62-44fe-8ab5-6b0f43a26338
     */
    #[TestDox('Horizontal line')]
    public function testHorizontalLine(): void
    {
        $garden = [
            ' * * ',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '1*2*1',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: c6f0a4b2-58d0-4bf6-ad8d-ccf4144f1f8e
     */
    #[TestDox('Horizontal line, flowers at edges')]
    public function testHorizontalLineFlowersAtEdges(): void
    {
        $garden = [
            '*   *',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '*1 1*',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: a54e84b7-3b25-44a8-b8cf-1753c8bb4cf5
     */
    #[TestDox('Vertical line')]
    public function testVerticalLine(): void
    {
        $garden = [
            ' ',
            '*',
            ' ',
            '*',
            ' ',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '1',
                '*',
                '2',
                '*',
                '1',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: b40f42f5-dec5-4abc-b167-3f08195189c1
     */
    #[TestDox('Vertical line, flowers at edges')]
    public function testVerticalLineFlowersAtEdges(): void
    {
        $garden = [
            '*',
            ' ',
            ' ',
            ' ',
            '*',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '*',
                '1',
                ' ',
                '1',
                '*',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: 58674965-7b42-4818-b930-0215062d543c
     */
    #[TestDox('Cross')]
    public function testCross(): void
    {
        $garden = [
            '  *  ',
            '  *  ',
            '*****',
            '  *  ',
            '  *  ',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                ' 2*2 ',
                '25*52',
                '*****',
                '25*52',
                ' 2*2 ',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: dd9d4ca8-9e68-4f78-a677-a2a70fd7a7b8
     */
    #[TestDox('Large garden')]
    public function testLargeGarden(): void
    {
        $garden = [
            ' *  * ',
            '  *   ',
            '    * ',
            '   * *',
            ' *  * ',
            '      ',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '1*22*1',
                '12*322',
                ' 123*2',
                '112*4*',
                '1*22*2',
                '111111',
            ],
            $subject->annotate()
        );
    }

    /**
     * uuid: 6e4ac13a-3e43-4728-a2e3-3551d4b1a996
     */
    #[TestDox('Multiple adjacent flowers')]
    public function testMultipleAdjacentFlowers(): void
    {
        $garden = [
            ' ** ',
        ];

        $subject = new FlowerField($garden);

        $this->assertSame(
            [
                '1**1',
            ],
            $subject->annotate()
        );
    }
}
