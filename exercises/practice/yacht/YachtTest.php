<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class YachtTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Yacht.php';
    }

    /**
     * uuid: 3060e4a5-4063-4deb-a380-a630b43a84b6
     */
    #[TestDox('Yacht')]
    public function testYacht(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            50,
            $yacht->score([5, 5, 5, 5, 5], 'yacht')
        );
    }

    /**
     * uuid: 15026df2-f567-482f-b4d5-5297d57769d9
     */
    #[TestDox('Not Yacht')]
    public function testNotYacht(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([1, 3, 3, 2, 5], 'yacht')
        );
    }

    /**
     * uuid: 36b6af0c-ca06-4666-97de-5d31213957a4
     */
    #[TestDox('Ones')]
    public function testOnes(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            3,
            $yacht->score([1, 1, 1, 3, 5], 'ones')
        );
    }

    /**
     * uuid: 023a07c8-6c6e-44d0-bc17-efc5e1b8205a
     */
    #[TestDox('Ones, out of order')]
    public function testOnesOutOfOrder(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            3,
            $yacht->score([3, 1, 1, 5, 1], 'ones')
        );
    }

    /**
     * uuid: 7189afac-cccd-4a74-8182-1cb1f374e496
     */
    #[TestDox('No ones')]
    public function testNoOnes(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([4, 3, 6, 5, 5], 'ones')
        );
    }

    /**
     * uuid: 793c4292-dd14-49c4-9707-6d9c56cee725
     */
    #[TestDox('Twos')]
    public function testTwos(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            2,
            $yacht->score([2, 3, 4, 5, 6], 'twos')
        );
    }

    /**
     * uuid: dc41bceb-d0c5-4634-a734-c01b4233a0c6
     */
    #[TestDox('Fours')]
    public function testFours(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            8,
            $yacht->score([1, 4, 1, 4, 1], 'fours')
        );
    }

    /**
     * uuid: f6125417-5c8a-4bca-bc5b-b4b76d0d28c8
     */
    #[TestDox('Yacht counted as threes')]
    public function testYachtCountedAsThrees(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            15,
            $yacht->score([3, 3, 3, 3, 3], 'threes')
        );
    }

    /**
     * uuid: 464fc809-96ed-46e4-acb8-d44e302e9726
     */
    #[TestDox('Yacht of 3s counted as fives')]
    public function testYachtOf3sCountedAsFives(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([3, 3, 3, 3, 3], 'fives')
        );
    }

    /**
     * uuid: d054227f-3a71-4565-a684-5c7e621ec1e9
     */
    #[TestDox('Fives')]
    public function testFives(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            10,
            $yacht->score([1, 5, 3, 5, 3], 'fives')
        );
    }

    /**
     * uuid: e8a036e0-9d21-443a-8b5f-e15a9e19a761
     */
    #[TestDox('Sixes')]
    public function testSixes(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            6,
            $yacht->score([2, 3, 4, 5, 6], 'sixes')
        );
    }

    /**
     * uuid: 51cb26db-6b24-49af-a9ff-12f53b252eea
     */
    #[TestDox('Full house two small, three big')]
    public function testFullHouseTwoSmallThreeBig(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            16,
            $yacht->score([2, 2, 4, 4, 4], 'full house')
        );
    }

    /**
     * uuid: 1822ca9d-f235-4447-b430-2e8cfc448f0c
     */
    #[TestDox('Full house three small, two big')]
    public function testFullHouseThreeSmallTwoBig(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            19,
            $yacht->score([5, 3, 3, 5, 3], 'full house')
        );
    }

    /**
     * uuid: b208a3fc-db2e-4363-a936-9e9a71e69c07
     */
    #[TestDox('Two pair is not a full house')]
    public function testTwoPairIsNotAFullHouse(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([2, 2, 4, 4, 5], 'full house')
        );
    }

    /**
     * uuid: b90209c3-5956-445b-8a0b-0ac8b906b1c2
     */
    #[TestDox('Four of a kind is not a full house')]
    public function testFourOfAKindIsNotAFullHouse(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([1, 4, 4, 4, 4], 'full house')
        );
    }

    /**
     * uuid: 32a3f4ee-9142-4edf-ba70-6c0f96eb4b0c
     */
    #[TestDox('Yacht is not a full house')]
    public function testYachtIsNotAFullHouse(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([2, 2, 2, 2, 2], 'full house')
        );
    }

    /**
     * uuid: b286084d-0568-4460-844a-ba79d71d79c6
     */
    #[TestDox('Four of a Kind')]
    public function testFourOfAKind(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            24,
            $yacht->score([6, 6, 4, 6, 6], 'four of a kind')
        );
    }

    /**
     * uuid: f25c0c90-5397-4732-9779-b1e9b5f612ca
     */
    #[TestDox('Yacht can be scored as Four of a Kind')]
    public function testYachtCanBeScoredAsFourOfAKind(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            12,
            $yacht->score([3, 3, 3, 3, 3], 'four of a kind')
        );
    }

    /**
     * uuid: 9f8ef4f0-72bb-401a-a871-cbad39c9cb08
     */
    #[TestDox('Full house is not Four of a Kind')]
    public function testFullHouseIsNotFourOfAKind(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([3, 3, 3, 5, 5], 'four of a kind')
        );
    }

    /**
     * uuid: b4743c82-1eb8-4a65-98f7-33ad126905cd
     */
    #[TestDox('Little Straight')]
    public function testLittleStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            30,
            $yacht->score([3, 5, 4, 1, 2], 'little straight')
        );
    }

    /**
     * uuid: 7ac08422-41bf-459c-8187-a38a12d080bc
     */
    #[TestDox('Little Straight as Big Straight')]
    public function testLittleStraightAsBigStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([1, 2, 3, 4, 5], 'big straight')
        );
    }

    /**
     * uuid: 97bde8f7-9058-43ea-9de7-0bc3ed6d3002
     */
    #[TestDox('Four in order but not a little straight')]
    public function testFourInOrderButNotALittleStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([1, 1, 2, 3, 4], 'little straight')
        );
    }

    /**
     * uuid: cef35ff9-9c5e-4fd2-ae95-6e4af5e95a99
     */
    #[TestDox('No pairs but not a little straight')]
    public function testNoPairsButNotALittleStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([1, 2, 3, 4, 6], 'little straight')
        );
    }

    /**
     * uuid: fd785ad2-c060-4e45-81c6-ea2bbb781b9d
     */
    #[TestDox('Minimum is 1, maximum is 5, but not a little straight')]
    public function testMinimumIs1MaximumIs5ButNotALittleStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([1, 1, 3, 4, 5], 'little straight')
        );
    }

    /**
     * uuid: 35bd74a6-5cf6-431a-97a3-4f713663f467
     */
    #[TestDox('Big Straight')]
    public function testBigStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            30,
            $yacht->score([4, 6, 2, 5, 3], 'big straight')
        );
    }

    /**
     * uuid: 87c67e1e-3e87-4f3a-a9b1-62927822b250
     */
    #[TestDox('Big Straight as little straight')]
    public function testBigStraightAsLittleStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([6, 5, 4, 3, 2], 'little straight')
        );
    }

    /**
     * uuid: c1fa0a3a-40ba-4153-a42d-32bc34d2521e
     */
    #[TestDox('No pairs but not a big straight')]
    public function testNoPairsButNotABigStraight(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            0,
            $yacht->score([6, 5, 4, 3, 1], 'big straight')
        );
    }

    /**
     * uuid: 207e7300-5d10-43e5-afdd-213e3ac8827d
     */
    #[TestDox('Choice')]
    public function testChoice(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            23,
            $yacht->score([3, 3, 5, 6, 6], 'choice')
        );
    }

    /**
     * uuid: b524c0cf-32d2-4b40-8fb3-be3500f3f135
     */
    #[TestDox('Yacht as choice')]
    public function testYachtAsChoice(): void
    {
        $yacht = new Yacht();
        $this->assertEquals(
            10,
            $yacht->score([2, 2, 2, 2, 2], 'choice')
        );
    }
}
