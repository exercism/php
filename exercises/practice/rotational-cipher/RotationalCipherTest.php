<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class RotationalCipherTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'RotationalCipher.php';
    }

    /**
     * uuid: 74e58a38-e484-43f1-9466-877a7515e10f
     */
    #[TestDox('Rotate a by 0, same output as input')]
    public function testRotateABy0SameOutputAsInput(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'a',
            $rotationalCipher->rotate('a', 0)
        );
    }

    /**
     * uuid: 7ee352c6-e6b0-4930-b903-d09943ecb8f5
     */
    #[TestDox('Rotate a by 1')]
    public function testRotateABy1(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'b',
            $rotationalCipher->rotate('a', 1)
        );
    }

    /**
     * uuid: edf0a733-4231-4594-a5ee-46a4009ad764
     */
    #[TestDox('Rotate a by 26, same output as input')]
    public function testRotateABy26SameOutputAsInput(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'a',
            $rotationalCipher->rotate('a', 26)
        );
    }

    /**
     * uuid: e3e82cb9-2a5b-403f-9931-e43213879300
     */
    #[TestDox('Rotate m by 13')]
    public function testRotateMBy13(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'z',
            $rotationalCipher->rotate('m', 13)
        );
    }

    /**
     * uuid: 19f9eb78-e2ad-4da4-8fe3-9291d47c1709
     */
    #[TestDox('Rotate n by 13 with wrap around alphabet')]
    public function testRotateNBy13WithWrapAroundAlphabet(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'a',
            $rotationalCipher->rotate('n', 13)
        );
    }

    /**
     * uuid: a116aef4-225b-4da9-884f-e8023ca6408a
     */
    #[TestDox('Rotate capital letters')]
    public function testRotateCapitalLetters(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'TRL',
            $rotationalCipher->rotate('OMG', 5)
        );
    }

    /**
     * uuid: 71b541bb-819c-4dc6-a9c3-132ef9bb737b
     */
    #[TestDox('Rotate spaces')]
    public function testRotateSpaces(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'T R L',
            $rotationalCipher->rotate('O M G', 5)
        );
    }

    /**
     * uuid: ef32601d-e9ef-4b29-b2b5-8971392282e6
     */
    #[TestDox('Rotate numbers')]
    public function testRotateNumbers(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'Xiwxmrk 1 2 3 xiwxmrk',
            $rotationalCipher->rotate('Testing 1 2 3 testing', 4)
        );
    }

    /**
     * uuid: 32dd74f6-db2b-41a6-b02c-82eb4f93e549
     */
    #[TestDox('Rotate punctuation')]
    public function testRotatePunctuation(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'Gzo\'n zvo, Bmviyhv!',
            $rotationalCipher->rotate('Let\'s eat, Grandma!', 21)
        );
    }

    /**
     * uuid: 9fb93fe6-42b0-46e6-9ec1-0bf0a062d8c9
     */
    #[TestDox('Rotate all letters')]
    public function testRotateAllLetters(): void
    {
        $rotationalCipher = new RotationalCipher();
        $this->assertEquals(
            'Gur dhvpx oebja sbk whzcf bire gur ynml qbt.',
            $rotationalCipher->rotate('The quick brown fox jumps over the lazy dog.', 13)
        );
    }
}
