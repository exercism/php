<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class TriangleTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once 'Triangle.php';
    }

    /**
     * uuid: 8b2c43ac-7257-43f9-b552-7631a91988af
     */
    #[TestDox('Equilateral triangle -> All sides are equal')]
    public function testEquilateralTriangleAllSidesAreEqual(): void
    {
        $triangle = new Triangle(2, 2, 2);

        $result = $triangle->isEquilateral();

        $this->assertTrue($result);
    }

    /**
     * uuid: 33eb6f87-0498-4ccf-9573-7f8c3ce92b7b
     */
    #[TestDox('Equilateral triangle -> Any side is unequal')]
    public function testEquilateralTriangleAnySideIsUnequal(): void
    {
        $triangle = new Triangle(2, 3, 2);

        $result = $triangle->isEquilateral();

        $this->assertFalse($result);
    }

    /**
     * uuid: c6585b7d-a8c0-4ad8-8a34-e21d36f7ad87
     */
    #[TestDox('Equilateral triangle -> No sides are equal')]
    public function testEquilateralTriangleNoSidesAreEqual(): void
    {
        $triangle = new Triangle(5, 4, 6);

        $result = $triangle->isEquilateral();

        $this->assertFalse($result);
    }

    /**
     * uuid: 16e8ceb0-eadb-46d1-b892-c50327479251
     */
    #[TestDox('Equilateral triangle -> All zero sides is not a triangle')]
    public function testEquilateralTriangleAllZeroSidesIsNotATriangle(): void
    {
        $triangle = new Triangle(0, 0, 0);

        $result = $triangle->isEquilateral();

        $this->assertFalse($result);
    }

    /**
     * uuid: cbc612dc-d75a-4c1c-87fc-e2d5edd70b71
     */
    #[TestDox('Isosceles triangle -> Last two sides are equal')]
    public function testIsoscelesTriangleLastTwoSidesAreEqual(): void
    {
        $triangle = new Triangle(3, 4, 4);

        $result = $triangle->isIsosceles();

        $this->assertTrue($result);
    }

    /**
     * uuid: e388ce93-f25e-4daf-b977-4b7ede992217
     */
    #[TestDox('Isosceles triangle -> First two sides are equal')]
    public function testIsoscelesTriangleFirstTwoSidesAreEqual(): void
    {
        $triangle = new Triangle(4, 4, 3);

        $result = $triangle->isIsosceles();

        $this->assertTrue($result);
    }

    /**
     * uuid: d2080b79-4523-4c3f-9d42-2da6e81ab30f
     */
    #[TestDox('Isosceles triangle -> First and last sides are equal')]
    public function testIsoscelesTriangleFirstAndLastSidesAreEqual(): void
    {
        $triangle = new Triangle(4, 3, 4);

        $result = $triangle->isIsosceles();

        $this->assertTrue($result);
    }

    /**
     * uuid: 8d71e185-2bd7-4841-b7e1-71689a5491d8
     */
    #[TestDox('Isosceles triangle -> Equilateral triangles are also isosceles')]
    public function testIsoscelesTriangleEquilateralTrianglesAreAlsoIsosceles(): void
    {
        $triangle = new Triangle(4, 4, 4);

        $result = $triangle->isIsosceles();

        $this->assertTrue($result);
    }

    /**
     * uuid: 840ed5f8-366f-43c5-ac69-8f05e6f10bbb
     */
    #[TestDox('Isosceles triangle -> No sides are equal')]
    public function testIsoscelesTriangleNoSidesAreEqual(): void
    {
        $triangle = new Triangle(2, 3, 4);

        $result = $triangle->isIsosceles();

        $this->assertFalse($result);
    }

    /**
     * uuid: 2eba0cfb-6c65-4c40-8146-30b608905eae
     */
    #[TestDox('Isosceles triangle -> First triangle inequality violation')]
    public function testIsoscelesTriangleFirstTriangleInequalityViolation(): void
    {
        $triangle = new Triangle(1, 1, 3);

        $result = $triangle->isIsosceles();

        $this->assertFalse($result);
    }

    /**
     * uuid: 278469cb-ac6b-41f0-81d4-66d9b828f8ac
     */
    #[TestDox('Isosceles triangle -> Second triangle inequality violation')]
    public function testIsoscelesTriangleSecondTriangleInequalityViolation(): void
    {
        $triangle = new Triangle(1, 3, 1);

        $result = $triangle->isIsosceles();

        $this->assertFalse($result);
    }

    /**
     * uuid: 90efb0c7-72bb-4514-b320-3a3892e278ff
     */
    #[TestDox('Isosceles triangle -> Third triangle inequality violation')]
    public function testIsoscelesTriangleThirdTriangleInequalityViolation(): void
    {
        $triangle = new Triangle(3, 1, 1);

        $result = $triangle->isIsosceles();

        $this->assertFalse($result);
    }

    /**
     * uuid: e8b5f09c-ec2e-47c1-abec-f35095733afb
     */
    #[TestDox('Scalene triangle -> No sides are equal')]
    public function testScaleneTriangleNoSidesAreEqual(): void
    {
        $triangle = new Triangle(5, 4, 6);

        $result = $triangle->isScalene();

        $this->assertTrue($result);
    }

    /**
     * uuid: 2510001f-b44d-4d18-9872-2303e7977dc1
     */
    #[TestDox('Scalene triangle -> All sides are equal')]
    public function testScaleneTriangleAllSidesAreEqual(): void
    {
        $triangle = new Triangle(4, 4, 4);

        $result = $triangle->isScalene();

        $this->assertFalse($result);
    }

    /**
     * uuid: c6e15a92-90d9-4fb3-90a2-eef64f8d3e1e
     */
    #[TestDox('Scalene triangle -> First and second sides are equal')]
    public function testScaleneTriangleFirstAndSecondSidesAreEqual(): void
    {
        $triangle = new Triangle(4, 4, 3);

        $result = $triangle->isScalene();

        $this->assertFalse($result);
    }

    /**
     * uuid: 3da23a91-a166-419a-9abf-baf4868fd985
     */
    #[TestDox('Scalene triangle -> First and third sides are equal')]
    public function testScaleneTriangleFirstAndThirdSidesAreEqual(): void
    {
        $triangle = new Triangle(3, 4, 3);

        $result = $triangle->isScalene();

        $this->assertFalse($result);
    }

    /**
     * uuid: b6a75d98-1fef-4c42-8e9a-9db854ba0a4d
     */
    #[TestDox('Scalene triangle -> Second and third sides are equal')]
    public function testScaleneTriangleSecondAndThirdSidesAreEqual(): void
    {
        $triangle = new Triangle(4, 3, 3);

        $result = $triangle->isScalene();

        $this->assertFalse($result);
    }

    /**
     * uuid: 70ad5154-0033-48b7-af2c-b8d739cd9fdc
     */
    #[TestDox('Scalene triangle -> May not violate triangle inequality')]
    public function testScaleneTriangleMayNotViolateTriangleInequality(): void
    {
        $triangle = new Triangle(7, 3, 2);

        $result = $triangle->isScalene();

        $this->assertFalse($result);
    }
}
