<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class ClockTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Clock.php';
    }

    /**
     * uuid: a577bacc-106b-496e-9792-b3083ea8705e
     */
    #[TestDox('Create a new clock with an initial time -> On the hour')]
    public function testOnTheHour(): void
    {
        $clock = new Clock(8, 0);

        $this->assertSame('08:00', (string) $clock);
    }

    /**
     * uuid: b5d0c360-3b88-489b-8e84-68a1c7a4fa23
     */
    #[TestDox('Create a new clock with an initial time -> Past the hour')]
    public function testPastTheHour(): void
    {
        $clock = new Clock(11, 9);

        $this->assertSame('11:09', (string) $clock);
    }

    /**
     * uuid: 473223f4-65f3-46ff-a9f7-7663c7e59440
     */
    #[TestDox('Create a new clock with an initial time -> Midnight is zero hours')]
    public function testMidnightIsZeroHours(): void
    {
        $clock = new Clock(24, 0);

        $this->assertSame('00:00', (string) $clock);
    }

    /**
     * uuid: ca95d24a-5924-447d-9a96-b91c8334725c
     */
    #[TestDox('Create a new clock with an initial time -> Hour rolls over')]
    public function testHourRollsOver(): void
    {
        $clock = new Clock(25, 0);

        $this->assertSame('01:00', (string) $clock);
    }

    /**
     * uuid: f3826de0-0925-4d69-8ac8-89aea7e52b78
     */
    #[TestDox('Create a new clock with an initial time -> Hour rolls over continuously')]
    public function testHourRollsOverContinuously(): void
    {
        $clock = new Clock(100, 0);

        $this->assertSame('04:00', (string) $clock);
    }

    /**
     * uuid: a02f7edf-dfd4-4b11-b21a-86de3cc6a95c
     */
    #[TestDox('Create a new clock with an initial time -> Sixty minutes is next hour')]
    public function testSixtyMinutesIsNextHour(): void
    {
        $clock = new Clock(1, 60);

        $this->assertSame('02:00', (string) $clock);
    }

    /**
     * uuid: 8f520df6-b816-444d-b90f-8a477789beb5
     */
    #[TestDox('Create a new clock with an initial time -> Minutes roll over')]
    public function testMinutesRollOver(): void
    {
        $clock = new Clock(0, 160);

        $this->assertSame('02:40', (string) $clock);
    }

    /**
     * uuid: c75c091b-47ac-4655-8d40-643767fc4eed
     */
    #[TestDox('Create a new clock with an initial time -> Minutes roll over continuously')]
    public function testMinutesRollOverContinuously(): void
    {
        $clock = new Clock(0, 1723);

        $this->assertSame('04:43', (string) $clock);
    }

    /**
     * uuid: 06343ecb-cf39-419d-a3f5-dcbae0cc4c57
     */
    #[TestDox('Create a new clock with an initial time -> Hour and minutes roll over')]
    public function testHourAndMinutesRollOver(): void
    {
        $clock = new Clock(25, 160);

        $this->assertSame('03:40', (string) $clock);
    }

    /**
     * uuid: be60810e-f5d9-4b58-9351-a9d1e90e660c
     */
    #[TestDox('Create a new clock with an initial time -> Hour and minutes roll over continuously')]
    public function testHourAndMinutesRollOverContinuously(): void
    {
        $clock = new Clock(201, 3001);

        $this->assertSame('11:01', (string) $clock);
    }

    /**
     * uuid: 1689107b-0b5c-4bea-aad3-65ec9859368a
     */
    #[TestDox('Create a new clock with an initial time -> Hour and minutes roll over to exactly midnight')]
    public function testHourAndMinutesRollOverToExactlyMidnight(): void
    {
        $clock = new Clock(72, 8640);

        $this->assertSame('00:00', (string) $clock);
    }

    /**
     * uuid: d3088ee8-91b7-4446-9e9d-5e2ad6219d91
     */
    #[TestDox('Create a new clock with an initial time -> Negative hour')]
    public function testNegativeHour(): void
    {
        $clock = new Clock(-1, 15);

        $this->assertSame('23:15', (string) $clock);
    }

    /**
     * uuid: 77ef6921-f120-4d29-bade-80d54aa43b54
     */
    #[TestDox('Create a new clock with an initial time -> Negative hour rolls over')]
    public function testNegativeHourRollsOver(): void
    {
        $clock = new Clock(-25, 0);

        $this->assertSame('23:00', (string) $clock);
    }

    /**
     * uuid: 359294b5-972f-4546-bb9a-a85559065234
     */
    #[TestDox('Create a new clock with an initial time -> Negative hour rolls over continuously')]
    public function testNegativeHourRollsOverContinuously(): void
    {
        $clock = new Clock(-91, 0);

        $this->assertSame('05:00', (string) $clock);
    }

    /**
     * uuid: 509db8b7-ac19-47cc-bd3a-a9d2f30b03c0
     */
    #[TestDox('Create a new clock with an initial time -> Negative minutes')]
    public function testNegativeMinutes(): void
    {
        $clock = new Clock(1, -40);

        $this->assertSame('00:20', (string) $clock);
    }

    /**
     * uuid: 5d6bb225-130f-4084-84fd-9e0df8996f2a
     */
    #[TestDox('Create a new clock with an initial time -> Negative minutes roll over')]
    public function testNegativeMinutesRollOver(): void
    {
        $clock = new Clock(1, -160);

        $this->assertSame('22:20', (string) $clock);
    }

    /**
     * uuid: d483ceef-b520-4f0c-b94a-8d2d58cf0484
     */
    #[TestDox('Create a new clock with an initial time -> Negative minutes roll over continuously')]
    public function testNegativeMinutesRollOverContinuously(): void
    {
        $clock = new Clock(1, -4820);

        $this->assertSame('16:40', (string) $clock);
    }

    /**
     * uuid: 1cd19447-19c6-44bf-9d04-9f8305ccb9ea
     */
    #[TestDox('Create a new clock with an initial time -> Negative sixty minutes is previous hour')]
    public function testNegativeSixtyMinutesIsPreviousHour(): void
    {
        $clock = new Clock(2, -60);

        $this->assertSame('01:00', (string) $clock);
    }

    /**
     * uuid: 9d3053aa-4f47-4afc-bd45-d67a72cef4dc
     */
    #[TestDox('Create a new clock with an initial time -> Negative hour and minutes both roll over')]
    public function testNegativeHourAndMinutesBothRollOver(): void
    {
        $clock = new Clock(-25, -160);

        $this->assertSame('20:20', (string) $clock);
    }

    /**
     * uuid: 51d41fcf-491e-4ca0-9cae-2aa4f0163ad4
     */
    #[TestDox('Create a new clock with an initial time -> Negative hour and minutes both roll over continuously')]
    public function testNegativeHourAndMinutesBothRollOverContinuously(): void
    {
        $clock = new Clock(-121, -5810);

        $this->assertSame('22:10', (string) $clock);
    }

    /**
     * uuid: d098e723-ad29-4ef9-997a-2693c4c9d89a
     */
    #[TestDox('Add minutes -> Add minutes')]
    public function testAddMinutes(): void
    {
        $clock = new Clock(10, 0);

        $this->assertSame(
            '10:03',
            (string) $clock->add(3)
        );
    }

    /**
     * uuid: b6ec8f38-e53e-4b22-92a7-60dab1f485f4
     */
    #[TestDox('Add minutes -> Add no minutes')]
    public function testAddNoMinutes(): void
    {
        $clock = new Clock(6, 41);

        $this->assertSame(
            '06:41',
            (string) $clock->add(0)
        );
    }

    /**
     * uuid: efd349dd-0785-453e-9ff8-d7452a8e7269
     */
    #[TestDox('Add minutes -> Add to next hour')]
    public function testAddToNextHour(): void
    {
        $clock = new Clock(0, 45);

        $this->assertSame(
            '01:25',
            (string) $clock->add(40)
        );
    }

    /**
     * uuid: 749890f7-aba9-4702-acce-87becf4ef9fe
     */
    #[TestDox('Add minutes -> Add more than one hour')]
    public function testAddMoreThanOneHour(): void
    {
        $clock = new Clock(10, 0);

        $this->assertSame(
            '11:01',
            (string) $clock->add(61)
        );
    }

    /**
     * uuid: da63e4c1-1584-46e3-8d18-c9dc802c1713
     */
    #[TestDox('Add minutes -> Add more than two hours with carry')]
    public function testAddMoreThanTwoHoursWithCarry(): void
    {
        $clock = new Clock(0, 45);

        $this->assertSame(
            '03:25',
            (string) $clock->add(160)
        );
    }

    /**
     * uuid: be167a32-3d33-4cec-a8bc-accd47ddbb71
     */
    #[TestDox('Add minutes -> Add across midnight')]
    public function testAddAcrossMidnight(): void
    {
        $clock = new Clock(23, 59);

        $this->assertSame(
            '00:01',
            (string) $clock->add(2)
        );
    }

    /**
     * uuid: 6672541e-cdae-46e4-8be7-a820cc3be2a8
     */
    #[TestDox('Add minutes -> Add more than one day (1500 min = 25 hrs)')]
    public function testAddMoreThanOneDay1500Min25Hrs(): void
    {
        $clock = new Clock(5, 32);

        $this->assertSame(
            '06:32',
            (string) $clock->add(1500)
        );
    }

    /**
     * uuid: 1918050d-c79b-4cb7-b707-b607e2745c7e
     */
    #[TestDox('Add minutes -> Add more than two days')]
    public function testAddMoreThanTwoDays(): void
    {
        $clock = new Clock(1, 1);

        $this->assertSame(
            '11:21',
            (string) $clock->add(3500)
        );
    }

    /**
     * uuid: 37336cac-5ede-43a5-9026-d426cbe40354
     */
    #[TestDox('Subtract minutes -> Subtract minutes')]
    public function testSubtractMinutes(): void
    {
        $clock = new Clock(10, 3);

        $this->assertSame(
            '10:00',
            (string) $clock->sub(3)
        );
    }

    /**
     * uuid: 0aafa4d0-3b5f-4b12-b3af-e3a9e09c047b
     */
    #[TestDox('Subtract minutes -> Subtract to previous hour')]
    public function testSubtractToPreviousHour(): void
    {
        $clock = new Clock(10, 3);

        $this->assertSame(
            '09:33',
            (string) $clock->sub(30)
        );
    }

    /**
     * uuid: 9b4e809c-612f-4b15-aae0-1df0acb801b9
     */
    #[TestDox('Subtract minutes -> Subtract more than an hour')]
    public function testSubtractMoreThanAnHour(): void
    {
        $clock = new Clock(10, 3);

        $this->assertSame(
            '08:53',
            (string) $clock->sub(70)
        );
    }

    /**
     * uuid: 8b04bb6a-3d33-4e6c-8de9-f5de6d2c70d6
     */
    #[TestDox('Subtract minutes -> Subtract across midnight')]
    public function testSubtractAcrossMidnight(): void
    {
        $clock = new Clock(0, 3);

        $this->assertSame(
            '23:59',
            (string) $clock->sub(4)
        );
    }

    /**
     * uuid: 07c3bbf7-ce4d-4658-86e8-4a77b7a5ccd9
     */
    #[TestDox('Subtract minutes -> Subtract more than two hours')]
    public function testSubtractMoreThanTwoHours(): void
    {
        $clock = new Clock(0, 0);

        $this->assertSame(
            '21:20',
            (string) $clock->sub(160)
        );
    }

    /**
     * uuid: 90ac8a1b-761c-4342-9c9c-cdc3ed5db097
     */
    #[TestDox('Subtract minutes -> Subtract more than two hours with borrow')]
    public function testSubtractMoreThanTwoHoursWithBorrow(): void
    {
        $clock = new Clock(6, 15);

        $this->assertSame(
            '03:35',
            (string) $clock->sub(160)
        );
    }

    /**
     * uuid: 2149f985-7136-44ad-9b29-ec023a97a2b7
     */
    #[TestDox('Subtract minutes -> Subtract more than one day (1500 min = 25 hrs)')]
    public function testSubtractMoreThanOneDay1500Min25Hrs(): void
    {
        $clock = new Clock(5, 32);

        $this->assertSame(
            '04:32',
            (string) $clock->sub(1500)
        );
    }

    /**
     * uuid: ba11dbf0-ac27-4acb-ada9-3b853ec08c97
     */
    #[TestDox('Subtract minutes -> Subtract more than two days')]
    public function testSubtractMoreThanTwoDays(): void
    {
        $clock = new Clock(2, 20);

        $this->assertSame(
            '00:20',
            (string) $clock->sub(3000)
        );
    }

    /**
     * uuid: f2fdad51-499f-4c9b-a791-b28c9282e311
     */
    #[TestDox('Compare two clocks for equality -> Clocks with same time')]
    public function testClocksWithSameTime(): void
    {
        $clock1 = new Clock(15, 37);
        $clock2 = new Clock(15, 37);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 5d409d4b-f862-4960-901e-ec430160b768
     */
    #[TestDox('Compare two clocks for equality -> Clocks a minute apart')]
    public function testClocksAMinuteApart(): void
    {
        $clock1 = new Clock(15, 36);
        $clock2 = new Clock(15, 37);

        $this->assertNotEquals($clock1, $clock2);
    }

    /**
     * uuid: a6045fcf-2b52-4a47-8bb2-ef10a064cba5
     */
    #[TestDox('Compare two clocks for equality -> Clocks an hour apart')]
    public function testClocksAnHourApart(): void
    {
        $clock1 = new Clock(14, 37);
        $clock2 = new Clock(15, 37);

        $this->assertNotEquals($clock1, $clock2);
    }

    /**
     * uuid: 66b12758-0be5-448b-a13c-6a44bce83527
     */
    #[TestDox('Compare two clocks for equality -> Clocks with hour overflow')]
    public function testClocksWithHourOverflow(): void
    {
        $clock1 = new Clock(10, 37);
        $clock2 = new Clock(34, 37);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 2b19960c-212e-4a71-9aac-c581592f8111
     */
    #[TestDox('Compare two clocks for equality -> Clocks with hour overflow by several days')]
    public function testClocksWithHourOverflowBySeveralDays(): void
    {
        $clock1 = new Clock(3, 11);
        $clock2 = new Clock(99, 11);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 6f8c6541-afac-4a92-b0c2-b10d4e50269f
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative hour')]
    public function testClocksWithNegativeHour(): void
    {
        $clock1 = new Clock(22, 40);
        $clock2 = new Clock(-2, 40);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: bb9d5a68-e324-4bf5-a75e-0e9b1f97a90d
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative hour that wraps')]
    public function testClocksWithNegativeHourThatWraps(): void
    {
        $clock1 = new Clock(17, 3);
        $clock2 = new Clock(-31, 3);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 56c0326d-565b-4d19-a26f-63b3205778b7
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative hour that wraps multiple times')]
    public function testClocksWithNegativeHourThatWrapsMultipleTimes(): void
    {
        $clock1 = new Clock(13, 49);
        $clock2 = new Clock(-83, 49);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: c90b9de8-ddff-4ffe-9858-da44a40fdbc2
     */
    #[TestDox('Compare two clocks for equality -> Clocks with minute overflow')]
    public function testClocksWithMinuteOverflow(): void
    {
        $clock1 = new Clock(0, 1);
        $clock2 = new Clock(0, 1441);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 533a3dc5-59a7-491b-b728-a7a34fe325de
     */
    #[TestDox('Compare two clocks for equality -> Clocks with minute overflow by several days')]
    public function testClocksWithMinuteOverflowBySeveralDays(): void
    {
        $clock1 = new Clock(2, 2);
        $clock2 = new Clock(2, 4322);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: fff49e15-f7b7-4692-a204-0f6052d62636
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative minute')]
    public function testClocksWithNegativeMinute(): void
    {
        $clock1 = new Clock(2, 40);
        $clock2 = new Clock(3, -20);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 605c65bb-21bd-43eb-8f04-878edf508366
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative minute that wraps')]
    public function testClocksWithNegativeMinuteThatWraps(): void
    {
        $clock1 = new Clock(4, 10);
        $clock2 = new Clock(5, -1490);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: b87e64ed-212a-4335-91fd-56da8421d077
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative minute that wraps multiple times')]
    public function testClocksWithNegativeMinuteThatWrapsMultipleTimes(): void
    {
        $clock1 = new Clock(6, 15);
        $clock2 = new Clock(6, -4305);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 822fbf26-1f3b-4b13-b9bf-c914816b53dd
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative hours and minutes')]
    public function testClocksWithNegativeHoursAndMinutes(): void
    {
        $clock1 = new Clock(7, 32);
        $clock2 = new Clock(-12, -268);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: e787bccd-cf58-4a1d-841c-ff80eaaccfaa
     */
    #[TestDox('Compare two clocks for equality -> Clocks with negative hours and minutes that wrap')]
    public function testClocksWithNegativeHoursAndMinutesThatWrap(): void
    {
        $clock1 = new Clock(18, 7);
        $clock2 = new Clock(-54, -11513);

        $this->assertEquals($clock1, $clock2);
    }

    /**
     * uuid: 96969ca8-875a-48a1-86ae-257a528c44f5
     */
    #[TestDox('Compare two clocks for equality -> Full clock and zeroed clock')]
    public function testFullClockAndZeroedClock(): void
    {
        $clock1 = new Clock(24, 0);
        $clock2 = new Clock(0, 0);

        $this->assertEquals($clock1, $clock2);
    }
}
