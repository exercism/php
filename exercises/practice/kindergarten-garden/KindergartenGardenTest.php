<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class KindergartenGardenTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'KindergartenGarden.php';
    }

    /**
     * uuid: 1fc316ed-17ab-4fba-88ef-3ae78296b692
     */
    #[TestDox('Partial garden -> Garden with single student')]
    public function testGardenWithSingleStudent(): void
    {
        $garden = new KindergartenGarden("RC\nGG");

        $this->assertSame(
            ['radishes', 'clover', 'grass', 'grass'],
            $garden->plants('Alice')
        );
    }

    /**
     * uuid: acd19dc1-2200-4317-bc2a-08f021276b40
     */
    #[TestDox('Partial garden -> Different garden with single student')]
    public function testDifferentGardenWithSingleStudent(): void
    {
        $garden = new KindergartenGarden("VC\nRC");

        $this->assertSame(
            ['violets', 'clover', 'radishes', 'clover'],
            $garden->plants('Alice')
        );
    }

    /**
     * uuid: c376fcc8-349c-446c-94b0-903947315757
     */
    #[TestDox('Partial garden -> Garden with two students')]
    public function testGardenWithTwoStudents(): void
    {
        $garden = new KindergartenGarden("VVCG\nVVRC");

        $this->assertSame(
            ['clover', 'grass', 'radishes', 'clover'],
            $garden->plants('Bob')
        );
    }

    /**
     * uuid: 2d620f45-9617-4924-9d27-751c80d17db9
     */
    #[TestDox("Partial garden -> Multiple students for the same garden with three students -> Second student's garden")]
    public function testSecondStudentSGarden(): void
    {
        $garden = new KindergartenGarden("VVCCGG\nVVCCGG");

        $this->assertSame(
            ['clover', 'clover', 'clover', 'clover'],
            $garden->plants('Bob')
        );
    }

    /**
     * uuid: 57712331-4896-4364-89f8-576421d69c44
     */
    #[TestDox("Partial garden -> Multiple students for the same garden with three students -> Third student's garden")]
    public function testThirdStudentSGarden(): void
    {
        $garden = new KindergartenGarden("VVCCGG\nVVCCGG");

        $this->assertSame(
            ['grass', 'grass', 'grass', 'grass'],
            $garden->plants('Charlie')
        );
    }

    /**
     * uuid: 149b4290-58e1-40f2-8ae4-8b87c46e765b
     */
    #[TestDox("Full garden -> For Alice, first student's garden")]
    public function testForAliceFirstStudentSGarden(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['violets', 'radishes', 'violets', 'radishes'],
            $garden->plants('Alice')
        );
    }

    /**
     * uuid: ba25dbbc-10bd-4a37-b18e-f89ecd098a5e
     */
    #[TestDox("Full garden -> For Bob, second student's garden")]
    public function testForBobSecondStudentSGarden(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['clover', 'grass', 'clover', 'clover'],
            $garden->plants('Bob')
        );
    }

    /**
     * uuid: 566b621b-f18e-4c5f-873e-be30544b838c
     */
    #[TestDox('Full garden -> For Charlie')]
    public function testForCharlie(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['violets', 'violets', 'clover', 'grass'],
            $garden->plants('Charlie')
        );
    }

    /**
     * uuid: 3ad3df57-dd98-46fc-9269-1877abf612aa
     */
    #[TestDox('Full garden -> For David')]
    public function testForDavid(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['radishes', 'violets', 'clover', 'radishes'],
            $garden->plants('David')
        );
    }

    /**
     * uuid: 0f0a55d1-9710-46ed-a0eb-399ba8c72db2
     */
    #[TestDox('Full garden -> For Eve')]
    public function testForEve(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['clover', 'grass', 'radishes', 'grass'],
            $garden->plants('Eve')
        );
    }

    /**
     * uuid: a7e80c90-b140-4ea1-aee3-f4625365c9a4
     */
    #[TestDox('Full garden -> For Fred')]
    public function testForFred(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['grass', 'clover', 'violets', 'clover'],
            $garden->plants('Fred')
        );
    }

    /**
     * uuid: 9d94b273-2933-471b-86e8-dba68694c615
     */
    #[TestDox('Full garden -> For Ginny')]
    public function testForGinny(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['clover', 'grass', 'grass', 'clover'],
            $garden->plants('Ginny')
        );
    }

    /**
     * uuid: f55bc6c2-ade8-4844-87c4-87196f1b7258
     */
    #[TestDox('Full garden -> For Harriet')]
    public function testForHarriet(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['violets', 'radishes', 'radishes', 'violets'],
            $garden->plants('Harriet')
        );
    }

    /**
     * uuid: 759070a3-1bb1-4dd4-be2c-7cce1d7679ae
     */
    #[TestDox('Full garden -> For Ileana')]
    public function testForIleana(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['grass', 'clover', 'violets', 'clover'],
            $garden->plants('Ileana')
        );
    }

    /**
     * uuid: 78578123-2755-4d4a-9c7d-e985b8dda1c6
     */
    #[TestDox('Full garden -> For Joseph')]
    public function testForJoseph(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['violets', 'clover', 'violets', 'grass'],
            $garden->plants('Joseph')
        );
    }

    /**
     * uuid: 6bb66df7-f433-41ab-aec2-3ead6e99f65b
     */
    #[TestDox("Full garden -> For Kincaid, second to last student's garden")]
    public function testForKincaidSecondToLastStudentSGarden(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['grass', 'clover', 'clover', 'grass'],
            $garden->plants('Kincaid')
        );
    }

    /**
     * uuid: d7edec11-6488-418a-94e6-ed509e0fa7eb
     */
    #[TestDox("Full garden -> For Larry, last student's garden")]
    public function testForLarryLastStudentSGarden(): void
    {
        $garden = new KindergartenGarden("VRCGVVRVCGGCCGVRGCVCGCGV\nVRCCCGCRRGVCGCRVVCVGCGCV");

        $this->assertSame(
            ['grass', 'violets', 'clover', 'violets'],
            $garden->plants('Larry')
        );
    }
}
