<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class BobTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Bob.php';
    }

    /**
     * uuid: 8a2e771d-d6f1-4e3f-b6c6-b41495556e37
     */
    #[TestDox('Asking a question')]
    public function testAskingAQuestion(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo('Does this cryogenic chamber make me look fat?')
        );
    }

    /**
     * uuid: 73a966dc-8017-47d6-bb32-cf07d1a5fcd9
     */
    #[TestDox('Shouting')]
    public function testShouting(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whoa, chill out!',
            $bob->respondTo('WATCH OUT!')
        );
    }

    /**
     * uuid: a5193c61-4a92-4f68-93e2-f554eb385ec6
     */
    #[TestDox('Forceful question')]
    public function testForcefulQuestion(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Calm down, I know what I\'m doing!',
            $bob->respondTo('WHAT\'S GOING ON?')
        );
    }

    /**
     * uuid: bc39f7c6-f543-41be-9a43-fd1c2f753fc0
     */
    #[TestDox('Silence')]
    public function testSilence(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Fine. Be that way!',
            $bob->respondTo('')
        );
    }

    /**
     * uuid: e162fead-606f-437a-a166-d051915cea8e
     */
    #[TestDox('Stating something')]
    public function testStatingSomething(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whatever.',
            $bob->respondTo('Tom-ay-to, tom-aaaah-to.')
        );
    }

    /**
     * uuid: 81080c62-4e4d-4066-b30a-48d8d76920d9
     */
    #[TestDox('Asking a numeric question')]
    public function testAskingANumericQuestion(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo('You are, what, like 15?')
        );
    }

    /**
     * uuid: 2a02716d-685b-4e2e-a804-2adaf281c01e
     */
    #[TestDox('Asking gibberish')]
    public function testAskingGibberish(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo('fffbbcbeab?')
        );
    }

    /**
     * uuid: bb0011c5-cd52-4a5b-8bfb-a87b6283b0e2
     */
    #[TestDox('Question with no letters')]
    public function testQuestionWithNoLetters(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo('4?')
        );
    }

    /**
     * uuid: 9bfc677d-ea3a-45f2-be44-35bc8fa3753e
     */
    #[TestDox('Non-letters with question')]
    public function testNonLettersWithQuestion(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo(':) ?')
        );
    }

    /**
     * uuid: 8608c508-f7de-4b17-985b-811878b3cf45
     */
    #[TestDox('Prattling on')]
    public function testPrattlingOn(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo('Wait! Hang on. Are you going to be OK?')
        );
    }

    /**
     * uuid: 05b304d6-f83b-46e7-81e0-4cd3ca647900
     */
    #[TestDox('Ending with whitespace')]
    public function testEndingWithWhitespace(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo('Okay if like my  spacebar  quite a bit?   ')
        );
    }

    /**
     * uuid: 2c7278ac-f955-4eb4-bf8f-e33eb4116a15
     */
    #[TestDox('Multiple line question')]
    public function testMultipleLineQuestion(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Sure.',
            $bob->respondTo("\nDoes this cryogenic chamber make\n me look fat?")
        );
    }

    /**
     * uuid: d6c98afd-df35-4806-b55e-2c457c3ab748
     */
    #[TestDox('Shouting gibberish')]
    public function testShoutingGibberish(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whoa, chill out!',
            $bob->respondTo('FCECDFCAAB')
        );
    }

    /**
     * uuid: 3c954328-86fb-4c71-8961-e18d6a5e2517
     */
    #[TestDox('Shouting a statement containing a question mark')]
    public function testShoutingAStatementContainingAQuestionMark(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whoa, chill out!',
            $bob->respondTo('DO LIONS EAT PEOPLE? AHHHHH.')
        );
    }

    /**
     * uuid: a20e0c54-2224-4dde-8b10-bd2cdd4f61bc
     */
    #[TestDox('Shouting numbers')]
    public function testShoutingNumbers(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whoa, chill out!',
            $bob->respondTo('1, 2, 3 GO!')
        );
    }

    /**
     * uuid: 496143c8-1c31-4c01-8a08-88427af85c66
     */
    #[TestDox('Shouting with special characters')]
    public function testShoutingWithSpecialCharacters(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whoa, chill out!',
            $bob->respondTo('ZOMG THE %^*@#$(*^ ZOMBIES ARE COMING!!11!!1!')
        );
    }

    /**
     * uuid: e6793c1c-43bd-4b8d-bc11-499aea73925f
     */
    #[TestDox('Shouting with no exclamation mark')]
    public function testShoutingWithNoExclamationMark(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whoa, chill out!',
            $bob->respondTo('I HATE THE DENTIST')
        );
    }

    /**
     * uuid: d6c47565-372b-4b09-b1dd-c40552b8378b
     */
    #[TestDox('Prolonged silence')]
    public function testProlongedSilence(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Fine. Be that way!',
            $bob->respondTo('          ')
        );
    }

    /**
     * uuid: 4428f28d-4100-4d85-a902-e5a78cb0ecd3
     */
    #[TestDox('Alternate silence')]
    public function testAlternateSilence(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Fine. Be that way!',
            $bob->respondTo("\t\t\t\t\t\t\t\t\t\t")
        );
    }

    /**
     * uuid: 72bd5ad3-9b2f-4931-a988-dce1f5771de2
     */
    #[TestDox('Other whitespace')]
    public function testOtherWhitespace(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Fine. Be that way!',
            $bob->respondTo("\n\r \t")
        );
    }

    /**
     * uuid: c02f9179-ab16-4aa7-a8dc-940145c385f7
     */
    #[TestDox('Talking forcefully')]
    public function testTalkingForcefully(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whatever.',
            $bob->respondTo('Hi there!')
        );
    }

    /**
     * uuid: 153c0e25-9bb5-4ec5-966e-598463658bcd
     */
    #[TestDox('Using acronyms in regular speech')]
    public function testUsingAcronymsInRegularSpeech(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whatever.',
            $bob->respondTo('It\'s OK if you don\'t want to go work for NASA.')
        );
    }

    /**
     * uuid: f7bc4b92-bdff-421e-a238-ae97f230ccac
     */
    #[TestDox('No letters')]
    public function testNoLetters(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whatever.',
            $bob->respondTo('1, 2, 3')
        );
    }

    /**
     * uuid: aa8097cc-c548-4951-8856-14a404dd236a
     */
    #[TestDox('Statement containing question mark')]
    public function testStatementContainingQuestionMark(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whatever.',
            $bob->respondTo('Ending with ? means a question.')
        );
    }

    /**
     * uuid: 5371ef75-d9ea-4103-bcfa-2da973ddec1b
     */
    #[TestDox('Starting with whitespace')]
    public function testStartingWithWhitespace(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whatever.',
            $bob->respondTo('         hmmmmmmm...')
        );
    }

    /**
     * uuid: 12983553-8601-46a8-92fa-fcaa3bc4a2a0
     */
    #[TestDox('Non-question ending with whitespace')]
    public function testNonQuestionEndingWithWhitespace(): void
    {
        $bob = new Bob();
        $this->assertEquals(
            'Whatever.',
            $bob->respondTo('This is a statement ending with whitespace      ')
        );
    }
}
