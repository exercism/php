<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class ProverbTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Proverb.php';
    }

    /**
     * uuid: e974b73e-7851-484f-8d6d-92e07fe742fc
     */
    #[TestDox('Zero pieces')]
    public function testZeroPieces(): void
    {
        $proverb = new Proverb();
        $this->assertEquals(
            [],
            $proverb->recite([])
        );
    }

    /**
     * uuid: 2fcd5f5e-8b82-4e74-b51d-df28a5e0faa4
     */
    #[TestDox('One piece')]
    public function testOnePiece(): void
    {
        $proverb = new Proverb();
        $this->assertEquals(
            ['And all for the want of a nail.'],
            $proverb->recite(['nail'])
        );
    }

    /**
     * uuid: d9d0a8a1-d933-46e2-aa94-eecf679f4b0e
     */
    #[TestDox('Two pieces')]
    public function testTwoPieces(): void
    {
        $proverb = new Proverb();
        $this->assertEquals(
            [
                'For want of a nail the shoe was lost.',
                'And all for the want of a nail.',
            ],
            $proverb->recite(['nail', 'shoe'])
        );
    }

    /**
     * uuid: c95ef757-5e94-4f0d-a6cb-d2083f5e5a83
     */
    #[TestDox('Three pieces')]
    public function testThreePieces(): void
    {
        $proverb = new Proverb();
        $this->assertEquals(
            [
                'For want of a nail the shoe was lost.',
                'For want of a shoe the horse was lost.',
                'And all for the want of a nail.',
            ],
            $proverb->recite(['nail', 'shoe', 'horse'])
        );
    }

    /**
     * uuid: 433fb91c-35a2-4d41-aeab-4de1e82b2126
     */
    #[TestDox('Full proverb')]
    public function testFullProverb(): void
    {
        $proverb = new Proverb();
        $this->assertEquals(
            [
                'For want of a nail the shoe was lost.',
                'For want of a shoe the horse was lost.',
                'For want of a horse the rider was lost.',
                'For want of a rider the message was lost.',
                'For want of a message the battle was lost.',
                'For want of a battle the kingdom was lost.',
                'And all for the want of a nail.',
            ],
            $proverb->recite([
                'nail',
                'shoe',
                'horse',
                'rider',
                'message',
                'battle',
                'kingdom',
            ])
        );
    }

    /**
     * uuid: c1eefa5a-e8d9-41c7-91d4-99fab6d6b9f7
     */
    #[TestDox('Four pieces modernized')]
    public function testFourPiecesModernized(): void
    {
        $proverb = new Proverb();
        $this->assertEquals(
            [
                'For want of a pin the gun was lost.',
                'For want of a gun the soldier was lost.',
                'For want of a soldier the battle was lost.',
                'And all for the want of a pin.',
            ],
            $proverb->recite([
                'pin',
                'gun',
                'soldier',
                'battle',
            ])
        );
    }
}
