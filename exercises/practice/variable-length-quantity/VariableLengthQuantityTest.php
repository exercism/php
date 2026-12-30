<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class VariableLengthQuantityTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'VariableLengthQuantity.php';
    }

    /**
     * uuid: 35c9db2e-f781-4c52-b73b-8e76427defd0
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Zero')]
    public function testZero(): void
    {
        $this->assertSame(
            [0x0],
            vlq_encode([0x0])
        );
    }

    /**
     * uuid: be44d299-a151-4604-a10e-d4b867f41540
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Arbitrary single byte')]
    public function testArbitrarySingleByte(): void
    {
        $this->assertSame(
            [0x40],
            vlq_encode([0x40])
        );
    }

    /**
     * uuid: 890bc344-cb80-45af-b316-6806a6971e81
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Asymmetric single byte')]
    public function testAsymmetricSingleByte(): void
    {
        $this->assertSame(
            [0x53],
            vlq_encode([0x53])
        );
    }

    /**
     * uuid: ea399615-d274-4af6-bbef-a1c23c9e1346
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Largest single byte')]
    public function testLargestSingleByte(): void
    {
        $this->assertSame(
            [0x7F],
            vlq_encode([0x7F])
        );
    }

    /**
     * uuid: 77b07086-bd3f-4882-8476-8dcafee79b1c
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Smallest double byte')]
    public function testSmallestDoubleByte(): void
    {
        $this->assertSame(
            [0x81, 0x0],
            vlq_encode([0x80])
        );
    }

    /**
     * uuid: 63955a49-2690-4e22-a556-0040648d6b2d
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Arbitrary double byte')]
    public function testArbitraryDoubleByte(): void
    {
        $this->assertSame(
            [0xC0, 0x0],
            vlq_encode([0x2000])
        );
    }

    /**
     * uuid: 4977d113-251b-4d10-a3ad-2f5a7756bb58
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Asymmetric double byte')]
    public function testAsymmetricDoubleByte(): void
    {
        $this->assertSame(
            [0x81, 0x2D],
            vlq_encode([0xAD])
        );
    }

    /**
     * uuid: 29da7031-0067-43d3-83a7-4f14b29ed97a
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Largest double byte')]
    public function testLargestDoubleByte(): void
    {
        $this->assertSame(
            [0xFF, 0x7F],
            vlq_encode([0x3FFF])
        );
    }

    /**
     * uuid: 3345d2e3-79a9-4999-869e-d4856e3a8e01
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Smallest triple byte')]
    public function testSmallestTripleByte(): void
    {
        $this->assertSame(
            [0x81, 0x80, 0x0],
            vlq_encode([0x4000])
        );
    }

    /**
     * uuid: 5df0bc2d-2a57-4300-a653-a75ee4bd0bee
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Arbitrary triple byte')]
    public function testArbitraryTripleByte(): void
    {
        $this->assertSame(
            [0xC0, 0x80, 0x0],
            vlq_encode([0x10_0000])
        );
    }

    /**
     * uuid: 6731045f-1e00-4192-b5ae-98b22e17e9f7
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Asymmetric triple byte')]
    public function testAsymmetricTripleByte(): void
    {
        $this->assertSame(
            [0x87, 0xAB, 0x1C],
            vlq_encode([0x1_D59C])
        );
    }

    /**
     * uuid: f51d8539-312d-4db1-945c-250222c6aa22
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Largest triple byte')]
    public function testLargestTripleByte(): void
    {
        $this->assertSame(
            [0xFF, 0xFF, 0x7F],
            vlq_encode([0x1F_FFFF])
        );
    }

    /**
     * uuid: da78228b-544f-47b7-8bfe-d16b35bbe570
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Smallest quadruple byte')]
    public function testSmallestQuadrupleByte(): void
    {
        $this->assertSame(
            [0x81, 0x80, 0x80, 0x0],
            vlq_encode([0x20_0000])
        );
    }

    /**
     * uuid: 11ed3469-a933-46f1-996f-2231e05d7bb6
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Arbitrary quadruple byte')]
    public function testArbitraryQuadrupleByte(): void
    {
        $this->assertSame(
            [0xC0, 0x80, 0x80, 0x0],
            vlq_encode([0x800_0000])
        );
    }

    /**
     * uuid: b45ef770-cbba-48c2-bd3c-c6362679516e
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Asymmetric quadruple byte')]
    public function testAsymmetricQuadrupleByte(): void
    {
        $this->assertSame(
            [0x81, 0xD5, 0xEE, 0x4],
            vlq_encode([0x35_7704])
        );
    }

    /**
     * uuid: d5f3f3c3-e0f1-4e7f-aad0-18a44f223d1c
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Largest quadruple byte')]
    public function testLargestQuadrupleByte(): void
    {
        $this->assertSame(
            [0xFF, 0xFF, 0xFF, 0x7F],
            vlq_encode([0xFFF_FFFF])
        );
    }

    /**
     * uuid: 91a18b33-24e7-4bfb-bbca-eca78ff4fc47
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Smallest quintuple byte')]
    public function testSmallestQuintupleByte(): void
    {
        $this->assertSame(
            [0x81, 0x80, 0x80, 0x80, 0x0],
            vlq_encode([0x1000_0000])
        );
    }

    /**
     * uuid: 5f34ff12-2952-4669-95fe-2d11b693d331
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Arbitrary quintuple byte')]
    public function testArbitraryQuintupleByte(): void
    {
        $this->assertSame(
            [0x8F, 0xF8, 0x80, 0x80, 0x0],
            vlq_encode([0xFF00_0000])
        );
    }

    /**
     * uuid: 9be46731-7cd5-415c-b960-48061cbc1154
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Asymmetric quintuple byte')]
    public function testAsymmetricQuintupleByte(): void
    {
        $this->assertSame(
            [0x88, 0xB3, 0x95, 0xC2, 0x5],
            vlq_encode([0x8665_6105])
        );
    }

    /**
     * uuid: 7489694b-88c3-4078-9864-6fe802411009
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Maximum 32-bit integer input')]
    public function testMaximum32BitIntegerInput(): void
    {
        $this->assertSame(
            [0x8F, 0xFF, 0xFF, 0xFF, 0x7F],
            vlq_encode([0xFFFF_FFFF])
        );
    }

    /**
     * uuid: f9b91821-cada-4a73-9421-3c81d6ff3661
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Two single-byte values')]
    public function testTwoSingleByteValues(): void
    {
        $this->assertSame(
            [0x40, 0x7F],
            vlq_encode([0x40, 0x7F])
        );
    }

    /**
     * uuid: 68694449-25d2-4974-ba75-fa7bb36db212
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Two multi-byte values')]
    public function testTwoMultiByteValues(): void
    {
        $this->assertSame(
            [0x81, 0x80, 0x0, 0xC8, 0xE8, 0x56],
            vlq_encode([0x4000, 0x12_3456])
        );
    }

    /**
     * uuid: 51a06b5c-de1b-4487-9a50-9db1b8930d85
     */
    #[TestDox('Encode a series of integers, producing a series of bytes. -> Many multi-byte values')]
    public function testManyMultiByteValues(): void
    {
        $this->assertSame(
            [
                0xC0, 0x0, 0xC8, 0xE8, 0x56, 0xFF,
                0xFF, 0xFF, 0x7F, 0x0, 0xFF, 0x7F,
                0x81, 0x80, 0x0,
            ],
            vlq_encode([
                0x2000, 0x12_3456, 0xFFF_FFFF, 0x0,
                0x3FFF, 0x4000,
            ])
        );
    }

    /**
     * uuid: baa73993-4514-4915-bac0-f7f585e0e59a
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> One byte')]
    public function testOneByte(): void
    {
        $this->assertSame(
            [0x7F],
            vlq_decode([0x7F])
        );
    }

    /**
     * uuid: 72e94369-29f9-46f2-8c95-6c5b7a595aee
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> Two bytes')]
    public function testTwoBytes(): void
    {
        $this->assertSame(
            [0x2000],
            vlq_decode([0xC0, 0x0])
        );
    }

    /**
     * uuid: df5a44c4-56f7-464e-a997-1db5f63ce691
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> Three bytes')]
    public function testThreeBytes(): void
    {
        $this->assertSame(
            [0x1F_FFFF],
            vlq_decode([0xFF, 0xFF, 0x7F])
        );
    }

    /**
     * uuid: 1bb58684-f2dc-450a-8406-1f3452aa1947
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> Four bytes')]
    public function testFourBytes(): void
    {
        $this->assertSame(
            [0x20_0000],
            vlq_decode([0x81, 0x80, 0x80, 0x0])
        );
    }

    /**
     * uuid: cecd5233-49f1-4dd1-a41a-9840a40f09cd
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> Maximum 32-bit integer')]
    public function testMaximum32BitInteger(): void
    {
        $this->assertSame(
            [0xFFFF_FFFF],
            vlq_decode([
                0x8F, 0xFF, 0xFF, 0xFF, 0x7F,
            ])
        );
    }

    /**
     * uuid: e7d74ba3-8b8e-4bcb-858d-d08302e15695
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> Incomplete sequence causes error')]
    public function testIncompleteSequenceCausesError(): void
    {
        $this->expectException(Exception::class);
        // Reason: 'incomplete sequence'

        vlq_decode([0xFF]);
    }

    /**
     * uuid: aa378291-9043-4724-bc53-aca1b4a3fcb6
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> Incomplete sequence causes error, even if value is zero')]
    public function testIncompleteSequenceCausesErrorEvenIfValueIsZero(): void
    {
        $this->expectException(Exception::class);
        // Reason: 'incomplete sequence'

        vlq_decode([0x80]);
    }

    /**
     * uuid: a91e6f5a-c64a-48e3-8a75-ce1a81e0ebee
     */
    #[TestDox('Decode a series of bytes, producing a series of integers. -> Multiple values')]
    public function testMultipleValues(): void
    {
        $this->assertSame(
            [
                0x2000, 0x12_3456, 0xFFF_FFFF, 0x0,
                0x3FFF, 0x4000,
            ],
            vlq_decode([
                0xC0, 0x0, 0xC8, 0xE8, 0x56, 0xFF,
                0xFF, 0xFF, 0x7F, 0x0, 0xFF, 0x7F,
                0x81, 0x80, 0x0,
            ])
        );
    }
}
