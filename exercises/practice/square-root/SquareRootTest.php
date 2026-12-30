<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class SquareRootTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'SquareRoot.php';
    }

    /**
     * uuid: 9b748478-7b0a-490c-b87a-609dacf631fd
     */
    #[TestDox('Root of 1')]
    public function testRootOf1(): void
    {
        $this->assertSame(1, squareRoot(1));
    }

    /**
     * uuid: 7d3aa9ba-9ac6-4e93-a18b-2e8b477139bb
     */
    #[TestDox('Root of 4')]
    public function testRootOf4(): void
    {
        $this->assertSame(2, squareRoot(4));
    }

    /**
     * uuid: 6624aabf-3659-4ae0-a1c8-25ae7f33c6ef
     */
    #[TestDox('Root of 25')]
    public function testRootOf25(): void
    {
        $this->assertSame(5, squareRoot(25));
    }

    /**
     * uuid: 93beac69-265e-4429-abb1-94506b431f81
     */
    #[TestDox('Root of 81')]
    public function testRootOf81(): void
    {
        $this->assertSame(9, squareRoot(81));
    }

    /**
     * uuid: fbddfeda-8c4f-4bc4-87ca-6991af35360e
     */
    #[TestDox('Root of 196')]
    public function testRootOf196(): void
    {
        $this->assertSame(14, squareRoot(196));
    }

    /**
     * uuid: c03d0532-8368-4734-a8e0-f96a9eb7fc1d
     */
    #[TestDox('Root of 65025')]
    public function testRootOf65025(): void
    {
        $this->assertSame(255, squareRoot(65025));
    }

    /*
     * PHP track addons
     */
    #[TestDox('Does not use or mention PHP square root functions')]
    public function testDoesNotUseOrMentionPhpSquareRootFunctions(): void
    {
        $code = file_get_contents(__DIR__ . '/SquareRoot.php');

        $this->assertStringNotContainsString('sqrt', $code, 'Please do not use the word "sqrt" anywhere in your code!');
    }
}
