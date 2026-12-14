<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class RaindropsTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Raindrops.php';
    }

    /**
     * uuid: 1575d549-e502-46d4-a8e1-6b7bec6123d8
     */
    #[TestDox('The sound for 1 is 1')]
    public function testTheSoundFor1Is1(): void
    {
        $this->assertSame(
            '1',
            raindrops(1)
        );
    }

    /**
     * uuid: 1f51a9f9-4895-4539-b182-d7b0a5ab2913
     */
    #[TestDox('The sound for 3 is Pling')]
    public function testTheSoundFor3IsPling(): void
    {
        $this->assertSame(
            'Pling',
            raindrops(3)
        );
    }

    /**
     * uuid: 2d9bfae5-2b21-4bcd-9629-c8c0e388f3e0
     */
    #[TestDox('The sound for 5 is Plang')]
    public function testTheSoundFor5IsPlang(): void
    {
        $this->assertSame(
            'Plang',
            raindrops(5)
        );
    }

    /**
     * uuid: d7e60daa-32ef-4c23-b688-2abff46c4806
     */
    #[TestDox('The sound for 7 is Plong')]
    public function testTheSoundFor7IsPlong(): void
    {
        $this->assertSame(
            'Plong',
            raindrops(7)
        );
    }

    /**
     * uuid: 6bb4947b-a724-430c-923f-f0dc3d62e56a
     */
    #[TestDox('The sound for 6 is Pling as it has a factor 3')]
    public function testTheSoundFor6IsPlingAsItHasAFactor3(): void
    {
        $this->assertSame(
            'Pling',
            raindrops(6)
        );
    }

    /**
     * uuid: ce51e0e8-d9d4-446d-9949-96eac4458c2d
     */
    #[TestDox('2 to the power 3 does not make a raindrop sound as 3 is the exponent not the base')]
    public function test2ToThePower3DoesNotMakeARaindropSoundAs3IsTheExponentNotTheBase(): void
    {
        $this->assertSame(
            '8',
            raindrops(8)
        );
    }

    /**
     * uuid: 0dd66175-e3e2-47fc-8750-d01739856671
     */
    #[TestDox('The sound for 9 is Pling as it has a factor 3')]
    public function testTheSoundFor9IsPlingAsItHasAFactor3(): void
    {
        $this->assertSame(
            'Pling',
            raindrops(9)
        );
    }

    /**
     * uuid: 022c44d3-2182-4471-95d7-c575af225c96
     */
    #[TestDox('The sound for 10 is Plang as it has a factor 5')]
    public function testTheSoundFor10IsPlangAsItHasAFactor5(): void
    {
        $this->assertSame(
            'Plang',
            raindrops(10)
        );
    }

    /**
     * uuid: 37ab74db-fed3-40ff-b7b9-04acdfea8edf
     */
    #[TestDox('The sound for 14 is Plong as it has a factor of 7')]
    public function testTheSoundFor14IsPlongAsItHasAFactorOf7(): void
    {
        $this->assertSame(
            'Plong',
            raindrops(14)
        );
    }

    /**
     * uuid: 31f92999-6afb-40ee-9aa4-6d15e3334d0f
     */
    #[TestDox('The sound for 15 is PlingPlang as it has factors 3 and 5')]
    public function testTheSoundFor15IsPlingPlangAsItHasFactors3And5(): void
    {
        $this->assertSame(
            'PlingPlang',
            raindrops(15)
        );
    }

    /**
     * uuid: ff9bb95d-6361-4602-be2c-653fe5239b54
     */
    #[TestDox('The sound for 21 is PlingPlong as it has factors 3 and 7')]
    public function testTheSoundFor21IsPlingPlongAsItHasFactors3And7(): void
    {
        $this->assertSame(
            'PlingPlong',
            raindrops(21)
        );
    }

    /**
     * uuid: d2e75317-b72e-40ab-8a64-6734a21dece1
     */
    #[TestDox('The sound for 25 is Plang as it has a factor 5')]
    public function testTheSoundFor25IsPlangAsItHasAFactor5(): void
    {
        $this->assertSame(
            'Plang',
            raindrops(25)
        );
    }

    /**
     * uuid: a09c4c58-c662-4e32-97fe-f1501ef7125c
     */
    #[TestDox('The sound for 27 is Pling as it has a factor 3')]
    public function testTheSoundFor27IsPlingAsItHasAFactor3(): void
    {
        $this->assertSame(
            'Pling',
            raindrops(27)
        );
    }

    /**
     * uuid: bdf061de-8564-4899-a843-14b48b722789
     */
    #[TestDox('The sound for 35 is PlangPlong as it has factors 5 and 7')]
    public function testTheSoundFor35IsPlangPlongAsItHasFactors5And7(): void
    {
        $this->assertSame(
            'PlangPlong',
            raindrops(35)
        );
    }

    /**
     * uuid: c4680bee-69ba-439d-99b5-70c5fd1a7a83
     */
    #[TestDox('The sound for 49 is Plong as it has a factor 7')]
    public function testTheSoundFor49IsPlongAsItHasAFactor7(): void
    {
        $this->assertSame(
            'Plong',
            raindrops(49)
        );
    }

    /**
     * uuid: 17f2bc9a-b65a-4d23-8ccd-266e8c271444
     */
    #[TestDox('The sound for 52 is 52')]
    public function testTheSoundFor52Is52(): void
    {
        $this->assertSame(
            '52',
            raindrops(52)
        );
    }

    /**
     * uuid: e46677ed-ff1a-419f-a740-5c713d2830e4
     */
    #[TestDox('The sound for 105 is PlingPlangPlong as it has factors 3, 5 and 7')]
    public function testTheSoundFor105IsPlingPlangPlongAsItHasFactors35And7(): void
    {
        $this->assertSame(
            'PlingPlangPlong',
            raindrops(105)
        );
    }

    /**
     * uuid: 13c6837a-0fcd-4b86-a0eb-20572f7deb0b
     */
    #[TestDox('The sound for 3125 is Plang as it has a factor 5')]
    public function testTheSoundFor3125IsPlangAsItHasAFactor5(): void
    {
        $this->assertSame(
            'Plang',
            raindrops(3125)
        );
    }
}
