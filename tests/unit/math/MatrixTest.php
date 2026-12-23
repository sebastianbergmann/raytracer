<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use function array_fill;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\ForAll;
use PHPUnit\Framework\Attributes\ForAllExternal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Property;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\PropertyBased\Generators;
use PHPUnit\Framework\PropertyBased\ValueGenerator;
use PHPUnit\Framework\TestCase;

#[CoversClass(Matrix::class)]
#[UsesClass(Point::class)]
#[UsesClass(Tuple::class)]
#[UsesClass(Vector::class)]
#[Group('math')]
#[Small]
final class MatrixTest extends TestCase
{
    /**
     * @return non-empty-array<non-empty-string, array{0: Matrix, 1: Matrix}>
     */
    public static function matrixInversionProvider(): array
    {
        return [
            '1x1 matrix' => [
                Matrix::fromArray([[0.25]]),
                Matrix::fromArray([[4.0]]),
            ],
            '2x2 matrix' => [
                Matrix::fromArray(
                    [
                        [-2.0, 1.0],
                        [1.5, -0.5],
                    ],
                ),
                Matrix::fromArray(
                    [
                        [1.0, 2.0],
                        [3.0, 4.0],
                    ],
                ),
            ],
            '3x3 matrix' => [
                Matrix::fromArray(
                    [
                        [-24.0, 18.0, 5.0],
                        [20.0, -15.0, -4.0],
                        [-5.0, 4.0, 1.0],
                    ],
                ),
                Matrix::fromArray(
                    [
                        [1.0, 2.0, 3.0],
                        [0.0, 1.0, 4.0],
                        [5.0, 6.0, 0.0],
                    ],
                ),
            ],
            '4x4 matrix' => [
                Matrix::fromArray(
                    [
                        [0.21805, 0.45113, 0.24060, -0.04511],
                        [-0.80827, -1.45677, -0.44361, 0.52068],
                        [-0.07895, -0.22368, -0.05263, 0.19737],
                        [-0.52256, -0.81391, -0.30075, 0.30639],
                    ],
                ),
                Matrix::fromArray(
                    [
                        [-5.0, 2.0, 6.0, -8.0],
                        [1.0, -5.0, 1.0, 8.0],
                        [7.0, 7.0, -6.0, -7.0],
                        [1.0, -3.0, 7.0, 4.0],
                    ],
                ),
            ],
            'another 4x4 matrix' => [
                Matrix::fromArray(
                    [
                        [-0.15385, -0.15385, -0.28205, -0.53846],
                        [-0.07692, 0.12308, 0.02564, 0.03077],
                        [0.35897, 0.35897, 0.43590, 0.92308],
                        [-0.69231, -0.69231, -0.76923, -1.92308],
                    ],
                ),
                Matrix::fromArray(
                    [
                        [8.0, -5.0, 9.0, 2.0],
                        [7.0, 5.0, 6.0, 1.0],
                        [-6.0, 0.0, 9.0, 6.0],
                        [-3.0, 0.0, -9.0, -4.0],
                    ],
                ),
            ],
            'yet another 4x4 matrix' => [
                Matrix::fromArray(
                    [
                        [-0.04074, -0.07778, 0.14444, -0.22222],
                        [-0.07778, 0.03333, 0.36667, -0.33333],
                        [-0.02901, -0.14630, -0.10926, 0.12963],
                        [0.17778, 0.06667, -0.26667, 0.33333],
                    ],
                ),
                Matrix::fromArray(
                    [
                        [9.0, 3.0, 0.0, 9.0],
                        [-5.0, -2.0, -6.0, -3.0],
                        [-4.0, 9.0, 6.0, 4.0],
                        [-7.0, 6.0, 6.0, 2.0],
                    ],
                ),
            ],
        ];
    }

    /**
     * Multiples of 1/100 from -1000 to 1000. Unlike the numbers that
     * RaytracerGenerators::coordinates() generates, most of these cannot be
     * represented exactly as floating-point numbers.
     *
     * @return ValueGenerator<float>
     */
    public static function decimals(): ValueGenerator
    {
        return Generators::integers(-100000, 100000)->map(
            static fn (int $hundredths): float => $hundredths / 100,
        );
    }

    /**
     * @return ValueGenerator<list<float>>
     */
    public static function rowsOfThreeDecimals(): ValueGenerator
    {
        return Generators::lists(self::decimals(), 3, 3);
    }

    public function test_a_2x2_matrix_can_be_represented(): void
    {
        $matrix = Matrix::fromArray(
            [
                [-3.0, 5.0],
                [1.0, -2.0],
            ],
        );

        $this->assertSame(-3.0, $matrix->element(0, 0));
        $this->assertSame(5.0, $matrix->element(0, 1));
        $this->assertSame(1.0, $matrix->element(1, 0));
        $this->assertSame(-2.0, $matrix->element(1, 1));

        $this->assertSame(2, $matrix->size());
    }

    public function test_a_3x3_matrix_can_be_represented(): void
    {
        $matrix = Matrix::fromArray(
            [
                [-3.0, 5.0, 0.0],
                [1.0, -2.0, -7.0],
                [0.0, 1.0, 1.0],
            ],
        );

        $this->assertSame(-3.0, $matrix->element(0, 0));
        $this->assertSame(5.0, $matrix->element(0, 1));
        $this->assertSame(0.0, $matrix->element(0, 2));
        $this->assertSame(1.0, $matrix->element(1, 0));
        $this->assertSame(-2.0, $matrix->element(1, 1));
        $this->assertSame(-7.0, $matrix->element(1, 2));
        $this->assertSame(0.0, $matrix->element(2, 0));
        $this->assertSame(1.0, $matrix->element(2, 1));
        $this->assertSame(1.0, $matrix->element(2, 2));

        $this->assertSame(3, $matrix->size());
    }

    public function test_a_4x4_matrix_can_be_represented(): void
    {
        $matrix = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0, 4.0],
                [5.5, 6.5, 7.5, 8.5],
                [9.0, 10.0, 11.0, 12.0],
                [13.5, 14.5, 15.5, 16.5],
            ],
        );

        $this->assertSame(1.0, $matrix->element(0, 0));
        $this->assertSame(2.0, $matrix->element(0, 1));
        $this->assertSame(3.0, $matrix->element(0, 2));
        $this->assertSame(4.0, $matrix->element(0, 3));
        $this->assertSame(5.5, $matrix->element(1, 0));
        $this->assertSame(6.5, $matrix->element(1, 1));
        $this->assertSame(7.5, $matrix->element(1, 2));
        $this->assertSame(8.5, $matrix->element(1, 3));
        $this->assertSame(9.0, $matrix->element(2, 0));
        $this->assertSame(10.0, $matrix->element(2, 1));
        $this->assertSame(11.0, $matrix->element(2, 2));
        $this->assertSame(12.0, $matrix->element(2, 3));
        $this->assertSame(13.5, $matrix->element(3, 0));
        $this->assertSame(14.5, $matrix->element(3, 1));
        $this->assertSame(15.5, $matrix->element(3, 2));
        $this->assertSame(16.5, $matrix->element(3, 3));

        $this->assertSame(4, $matrix->size());
    }

    public function test_the_4x4_identity_matrix_can_be_created(): void
    {
        $matrix = Matrix::identity(4);

        $this->assertSame(1.0, $matrix->element(0, 0));
        $this->assertSame(0.0, $matrix->element(0, 1));
        $this->assertSame(0.0, $matrix->element(0, 2));
        $this->assertSame(0.0, $matrix->element(0, 3));
        $this->assertSame(0.0, $matrix->element(1, 0));
        $this->assertSame(1.0, $matrix->element(1, 1));
        $this->assertSame(0.0, $matrix->element(1, 2));
        $this->assertSame(0.0, $matrix->element(1, 3));
        $this->assertSame(0.0, $matrix->element(2, 0));
        $this->assertSame(0.0, $matrix->element(2, 1));
        $this->assertSame(1.0, $matrix->element(2, 2));
        $this->assertSame(0.0, $matrix->element(2, 3));
        $this->assertSame(0.0, $matrix->element(3, 0));
        $this->assertSame(0.0, $matrix->element(3, 1));
        $this->assertSame(0.0, $matrix->element(3, 2));
        $this->assertSame(1.0, $matrix->element(3, 3));

        $this->assertSame(4, $matrix->size());
    }

    public function test_an_MxN_matrix_cannot_be_represented(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Matrix::fromArray(
            [
                [1.0],
                [2.0, 3.0],
            ],
        );
    }

    public function test_two_matrices_can_be_compared(): void
    {
        $a = Matrix::fromArray(
            [
                [-3.0, 5.0],
                [1.0, -2.0],
            ],
        );

        $b = Matrix::fromArray(
            [
                [3.0, -5.0],
                [-1.0, 2.0],
            ],
        );

        $c = Matrix::fromArray(
            [
                [-3.0, 5.0, 0.0],
                [1.0, -2.0, -7.0],
                [0.0, 1.0, 1.0],
            ],
        );

        $this->assertTrue($a->equalTo($a));
        $this->assertFalse($a->equalTo($b));
        $this->assertFalse($a->equalTo($c));
    }

    public function test_two_matrices_of_same_size_can_be_multiplied_together(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0, 4.0],
                [2.0, 3.0, 4.0, 5.0],
                [3.0, 4.0, 5.0, 6.0],
                [4.0, 5.0, 6.0, 7.0],
            ],
        );

        $b = Matrix::fromArray(
            [
                [0.0, 1.0, 2.0, 4.0],
                [1.0, 2.0, 4.0, 8.0],
                [2.0, 4.0, 8.0, 16.0],
                [4.0, 8.0, 16.0, 32.0],
            ],
        );

        $c = $a->multiply($b);

        $this->assertTrue(
            $c->equalTo(
                Matrix::fromArray(
                    [
                        [24.0, 49.0, 98.0, 196.0],
                        [31.0, 64.0, 128.0, 256.0],
                        [38.0, 79.0, 158.0, 316.0],
                        [45.0, 94.0, 188.0, 376.0],
                    ],
                ),
            ),
        );
    }

    public function test_a_4x4_matrix_can_be_multiplied_by_the_4x4_identity_matrix(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0, 4.0],
                [2.0, 3.0, 4.0, 5.0],
                [3.0, 4.0, 5.0, 6.0],
                [4.0, 5.0, 6.0, 7.0],
            ],
        );

        $i = Matrix::identity(4);

        $c = $a->multiply($i);

        $this->assertTrue($c->equalTo($a));
    }

    public function test_a_4x4_matrix_can_be_multiplied_by_a_tuple(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0, 4.0],
                [2.0, 4.0, 4.0, 2.0],
                [8.0, 6.0, 4.0, 1.0],
                [0.0, 0.0, 0.0, 1.0],
            ],
        );

        $b = Tuple::point(1.0, 2.0, 3.0);

        $this->assertTrue($a->multiplyBy($b)->equalTo(Tuple::point(18.0, 24.0, 33.0)));
    }

    public function test_other_matrices_cannot_be_multiplied_by_a_tuple(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0],
                [2.0, 4.0, 4.0],
                [8.0, 6.0, 4.0],
            ],
        );

        $b = Tuple::point(1.0, 2.0, 3.0);

        $this->expectException(RuntimeException::class);

        $a->multiplyBy($b);
    }

    public function test_a_4x4_matrix_can_transform_a_point(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0, 4.0],
                [2.0, 4.0, 4.0, 2.0],
                [8.0, 6.0, 4.0, 1.0],
                [0.0, 0.0, 0.0, 1.0],
            ],
        );

        $this->assertEquals(Point::from(18.0, 24.0, 33.0), $a->transformPoint(Point::from(1.0, 2.0, 3.0)));
    }

    public function test_the_last_row_and_the_last_column_of_a_4x4_matrix_do_not_affect_a_vector(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0, 4.0],
                [2.0, 4.0, 4.0, 2.0],
                [8.0, 6.0, 4.0, 1.0],
                [5.0, 6.0, 7.0, 8.0],
            ],
        );

        $this->assertEquals(Vector::from(14.0, 22.0, 32.0), $a->transformVector(Vector::from(1.0, 2.0, 3.0)));
    }

    public function test_other_matrices_cannot_transform_a_point(): void
    {
        $this->expectException(RuntimeException::class);

        /* @noinspection UnusedFunctionResultInspection */
        Matrix::identity(3)->transformPoint(Point::from(1.0, 2.0, 3.0));
    }

    public function test_other_matrices_cannot_transform_a_vector(): void
    {
        $this->expectException(RuntimeException::class);

        /* @noinspection UnusedFunctionResultInspection */
        Matrix::identity(3)->transformVector(Vector::from(1.0, 2.0, 3.0));
    }

    /**
     * @param int<0, 3> $column
     */
    #[Property]
    #[TestWith([0, 1.0])]
    #[TestWith([1, 1.0])]
    #[TestWith([2, 1.0])]
    #[TestWith([3, 1.0])]
    public function test_a_matrix_with_another_last_row_cannot_transform_a_point(
        int $column,
        #[ForAllExternal(RaytracerGenerators::class, 'nonZeroCoordinates')]
        float $difference,
    ): void {
        $elements = [
            [1.0, 0.0, 0.0, 0.0],
            [0.0, 1.0, 0.0, 0.0],
            [0.0, 0.0, 1.0, 0.0],
            [0.0, 0.0, 0.0, 1.0],
        ];

        $elements[3][$column] += $difference;

        $this->expectException(RuntimeException::class);

        /* @noinspection UnusedFunctionResultInspection */
        Matrix::fromArray($elements)->transformPoint(Point::from(1.0, 2.0, 3.0));
    }

    public function test_a_matrix_can_be_transposed(): void
    {
        $a = Matrix::fromArray(
            [
                [0.0, 9.0, 3.0, 0.0],
                [9.0, 8.0, 0.0, 8.0],
                [1.0, 8.0, 5.0, 3.0],
                [0.0, 0.0, 5.0, 8.0],
            ],
        );

        $b = $a->transpose();

        $this->assertTrue(
            $b->equalTo(
                Matrix::fromArray(
                    [
                        [0.0, 9.0, 1.0, 0.0],
                        [9.0, 8.0, 8.0, 0.0],
                        [3.0, 0.0, 5.0, 5.0],
                        [0.0, 8.0, 3.0, 8.0],
                    ],
                ),
            ),
        );
    }

    public function test_the_identity_matrix_can_be_transposed(): void
    {
        $i = Matrix::identity(4);

        $this->assertTrue($i->equalTo($i->transpose()));
    }

    public function test_the_determinant_of_a_2x2_matrix_can_be_calculated(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 5.0],
                [-3.0, 2.0],
            ],
        );

        $this->assertSame(17.0, $a->determinant());
    }

    public function test_a_submatrix_of_a_3x3_matrix_is_a_2x2_matrix(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 5.0, 0.0],
                [-3.0, 2.0, 7.0],
                [0.0, 6.0, -3.0],
            ],
        );

        $this->assertTrue(
            $a->submatrix(0, 2)->equalTo(
                Matrix::fromArray(
                    [
                        [-3.0, 2.0],
                        [0.0, 6.0],
                    ],
                ),
            ),
        );
    }

    public function test_a_submatrix_of_a_4x4_matrix_is_a_3x3_matrix(): void
    {
        $a = Matrix::fromArray(
            [
                [-6.0, 1.0, 1.0, 6.0],
                [-8.0, 5.0, 8.0, 6.0],
                [-1.0, 0.0, 8.0, 2.0],
                [-7.0, 1.0, -1.0, 1.0],
            ],
        );

        $this->assertTrue(
            $a->submatrix(2, 1)->equalTo(
                Matrix::fromArray(
                    [
                        [-6.0, 1.0, 6.0],
                        [-8.0, 8.0, 6.0],
                        [-7.0, -1.0, 1.0],
                    ],
                ),
            ),
        );
    }

    public function test_the_minor_of_a_3x3_matrix_can_be_calculated(): void
    {
        $a = Matrix::fromArray(
            [
                [3.0, 5.0, 0.0],
                [2.0, -1.0, -7.0],
                [6.0, -1.0, 5.0],
            ],
        );

        $b = $a->submatrix(1, 0);

        $this->assertSame(25.0, $b->determinant());
        $this->assertSame(25.0, $a->minor(1, 0));
    }

    public function test_the_cofactor_of_a_3x3_matrix_can_be_calculated(): void
    {
        $a = Matrix::fromArray(
            [
                [3.0, 5.0, 0.0],
                [2.0, -1.0, -7.0],
                [6.0, -1.0, 5.0],
            ],
        );

        $this->assertSame(-12.0, $a->minor(0, 0));
        $this->assertSame(-12.0, $a->cofactor(0, 0));
        $this->assertSame(25.0, $a->minor(1, 0));
        $this->assertSame(-25.0, $a->cofactor(1, 0));
    }

    public function test_the_determinant_of_a_3x3_matrix_can_be_calculated(): void
    {
        $a = Matrix::fromArray(
            [
                [1.0, 2.0, 6.0],
                [-5.0, 8.0, -4.0],
                [2.0, 6.0, 4.0],
            ],
        );

        $this->assertSame(56.0, $a->cofactor(0, 0));
        $this->assertSame(12.0, $a->cofactor(0, 1));
        $this->assertSame(-46.0, $a->cofactor(0, 2));
        $this->assertSame(-196.0, $a->determinant());
    }

    public function test_the_determinant_of_a_4x4_matrix_can_be_calculated(): void
    {
        $a = Matrix::fromArray(
            [
                [-2.0, -8.0, 3.0, 5.0],
                [-3.0, 1.0, 7.0, 3.0],
                [1.0, 2.0, -9.0, 6.0],
                [-6.0, 7.0, 7.0, -9.0],
            ],
        );

        $this->assertSame(690.0, $a->cofactor(0, 0));
        $this->assertSame(447.0, $a->cofactor(0, 1));
        $this->assertSame(210.0, $a->cofactor(0, 2));
        $this->assertSame(51.0, $a->cofactor(0, 3));
        $this->assertSame(-4071.0, $a->determinant());
    }

    public function test_an_invertible_matrix_is_recognized_as_invertible(): void
    {
        $a = Matrix::fromArray(
            [
                [6.0, 4.0, 4.0, 4.0],
                [5.0, 5.0, 7.0, 6.0],
                [4.0, -9.0, 3.0, -7.0],
                [9.0, 1.0, 7.0, -6.0],
            ],
        );

        $this->assertSame(-2120.0, $a->determinant());
        $this->assertTrue($a->invertible());
    }

    #[TestDox('A non-invertible matrix is recognized as non-invertible')]
    public function test_a_noninvertible_matrix_is_recognized_as_noninvertible(): void
    {
        $a = Matrix::fromArray(
            [
                [-4.0, 2.0, -2.0, -3.0],
                [9.0, 6.0, 2.0, 6.0],
                [0.0, -5.0, 1.0, -5.0],
                [0.0, 0.0, 0.0, 0.0],
            ],
        );

        $this->assertSame(0.0, $a->determinant());
        $this->assertFalse($a->invertible());
    }

    #[DataProvider('matrixInversionProvider')]
    public function test_the_inverse_of_a_matrix_can_be_calculated_for(Matrix $expected, Matrix $matrix): void
    {
        $this->assertTrue($matrix->inverse()->equalTo($expected, 0.01));
    }

    public function test_the_product_of_two_matrices_can_be_multiplied_by_its_inverse(): void
    {
        $a = Matrix::fromArray(
            [
                [3.0, -9.0, 7.0, 3.0],
                [3.0, -8.0, 2.0, -9.0],
                [-4.0, 4.0, 4.0, 1.0],
                [-6.0, 5.0, -1.0, 1.0],
            ],
        );

        $b = Matrix::fromArray(
            [
                [8.0, 2.0, 2.0, 2.0],
                [3.0, -1.0, 7.0, 0.0],
                [7.0, 0.0, 5.0, 4.0],
                [6.0, -2.0, 0.0, 5.0],
            ],
        );

        $c = $a->multiply($b);

        $this->assertTrue($a->equalTo($c->multiply($b->inverse())));
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_transposing_twice_gives_back_the_matrix_and_a_product_is_transposed_by_transposing_its_factors_in_reverse_order(int $size): void
    {
        $a = $this->draw(RaytracerGenerators::matricesOfSize($size), 'a');
        $b = $this->draw(RaytracerGenerators::matricesOfSize($size), 'b');

        $this->assertEquals($a, $a->transpose()->transpose());
        $this->assertEquals($a->multiply($b)->transpose(), $b->transpose()->multiply($a->transpose()));
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_multiplication_is_associative_and_the_identity_matrix_is_its_neutral_element(int $size): void
    {
        $a = $this->draw(RaytracerGenerators::matricesOfSize($size), 'a');
        $b = $this->draw(RaytracerGenerators::matricesOfSize($size), 'b');
        $c = $this->draw(RaytracerGenerators::matricesOfSize($size), 'c');

        $this->assertEquals($a->multiply($b)->multiply($c), $a->multiply($b->multiply($c)));
        $this->assertEquals($a, $a->multiply(Matrix::identity($size)));
        $this->assertEquals($a, Matrix::identity($size)->multiply($a));
    }

    #[Property]
    public function test_multiplying_a_tuple_by_a_product_is_multiplying_it_by_the_factors_one_after_the_other(
        #[ForAllExternal(RaytracerGenerators::class, 'tuples')]
        Tuple $t,
    ): void {
        $a = $this->draw(RaytracerGenerators::matricesOfSize(4), 'a');
        $b = $this->draw(RaytracerGenerators::matricesOfSize(4), 'b');

        $this->assertEquals($a->multiply($b)->multiplyBy($t), $a->multiplyBy($b->multiplyBy($t)));
        $this->assertEquals($t, Matrix::identity(4)->multiplyBy($t));
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_the_determinant_of_an_identity_matrix_is_one(int $size): void
    {
        $this->assertSame(1.0, Matrix::identity($size)->determinant());
        $this->assertTrue(Matrix::identity($size)->invertible());
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_the_determinant_is_multiplicative_and_not_changed_by_transposition(int $size): void
    {
        $a = $this->draw(RaytracerGenerators::matricesOfSize($size), 'a');
        $b = $this->draw(RaytracerGenerators::matricesOfSize($size), 'b');

        $this->assertEqualsWithDelta($a->determinant(), $a->transpose()->determinant(), 0.0);
        $this->assertEqualsWithDelta($a->determinant() * $b->determinant(), $a->multiply($b)->determinant(), 0.0);
    }

    /**
     * @param int<2, 4> $size
     */
    #[Property]
    public function test_swapping_two_rows_negates_the_determinant(int $size): void
    {
        $rows   = $this->draw(RaytracerGenerators::rowsOfSize($size), 'rows');
        $first  = $this->draw(Generators::integers(0, $size - 2), 'first row');
        $second = $this->draw(Generators::integers($first + 1, $size - 1), 'second row');

        $swapped          = $rows;
        $swapped[$first]  = $rows[$second];
        $swapped[$second] = $rows[$first];

        $this->assertEqualsWithDelta(
            -Matrix::fromArray($rows)->determinant(),
            Matrix::fromArray($swapped)->determinant(),
            0.0,
        );
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_the_determinant_is_the_sum_of_the_elements_of_any_row_or_column_multiplied_by_their_cofactors(int $size): void
    {
        $a           = $this->draw(RaytracerGenerators::matricesOfSize($size), 'a');
        $determinant = $a->determinant();

        for ($i = 0; $i < $size; $i++) {
            $alongRow    = 0.0;
            $alongColumn = 0.0;

            for ($j = 0; $j < $size; $j++) {
                $alongRow    += $a->element($i, $j) * $a->cofactor($i, $j);
                $alongColumn += $a->element($j, $i) * $a->cofactor($j, $i);
            }

            $this->assertEqualsWithDelta($determinant, $alongRow, 0.0);
            $this->assertEqualsWithDelta($determinant, $alongColumn, 0.0);
        }
    }

    /**
     * @param int<2, 4> $size
     */
    #[Property]
    public function test_a_submatrix_is_the_matrix_without_one_of_its_rows_and_one_of_its_columns(int $size): void
    {
        $a      = $this->draw(RaytracerGenerators::matricesOfSize($size), 'a');
        $row    = $this->draw(Generators::integers(0, $size - 1), 'row');
        $column = $this->draw(Generators::integers(0, $size - 1), 'column');

        $submatrix = $a->submatrix($row, $column);

        $this->assertSame($size - 1, $submatrix->size());

        for ($i = 0; $i < $size - 1; $i++) {
            for ($j = 0; $j < $size - 1; $j++) {
                $this->assertSame(
                    $a->element($i < $row ? $i : $i + 1, $j < $column ? $j : $j + 1),
                    $submatrix->element($i, $j),
                );
            }
        }
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_the_product_of_an_invertible_matrix_and_its_inverse_is_the_identity_matrix(int $size): void
    {
        $a = $this->draw(RaytracerGenerators::invertibleMatricesOfSize($size), 'a');

        $this->assertTrue($a->invertible());
        $this->assertEqualsWithDelta(Matrix::identity($size), $a->multiply($a->inverse()), 0.000000001);
        $this->assertEqualsWithDelta(Matrix::identity($size), $a->inverse()->multiply($a), 0.000000001);
        $this->assertEqualsWithDelta(1.0, $a->determinant() * $a->inverse()->determinant(), 0.000000001);
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_inverting_twice_gives_back_the_matrix_and_a_product_is_inverted_by_inverting_its_factors_in_reverse_order(int $size): void
    {
        $a = $this->draw(RaytracerGenerators::invertibleMatricesOfSize($size), 'a');
        $b = $this->draw(RaytracerGenerators::invertibleMatricesOfSize($size), 'b');

        $this->assertEqualsWithDelta($a, $a->inverse()->inverse(), 0.00000001);
        $this->assertEqualsWithDelta($a->multiply($b)->inverse(), $b->inverse()->multiply($a->inverse()), 0.00000001);
    }

    /**
     * @param list<float> $a
     * @param list<float> $b
     */
    #[Property]
    #[TestWith([[0.1, 0.2, 0.3], [0.4, 0.5, 0.6], 0.7, 0.8], 'determinant is almost, but not exactly, zero')]
    #[TestWith([[1.0, 2.0, 3.0], [4.0, 5.0, 6.0], 1.0, 1.0], 'determinant is exactly zero')]
    public function test_a_matrix_with_a_row_that_is_a_combination_of_its_other_rows_is_not_invertible(
        #[ForAll('rowsOfThreeDecimals')]
        array $a,
        #[ForAll('rowsOfThreeDecimals')]
        array $b,
        #[ForAll('decimals')]
        float $f,
        #[ForAll('decimals')]
        float $g,
    ): void {
        $matrix = Matrix::fromArray(
            [
                $a,
                $b,
                [
                    $f * $a[0] + $g * $b[0],
                    $f * $a[1] + $g * $b[1],
                    $f * $a[2] + $g * $b[2],
                ],
            ],
        );

        $this->assertFalse($matrix->invertible());

        $this->expectException(RuntimeException::class);

        /* @noinspection UnusedFunctionResultInspection */
        $matrix->inverse();
    }

    /**
     * @param int<1, 4> $size
     */
    #[Property]
    public function test_matrices_are_equal_exactly_when_they_have_the_same_size_and_none_of_their_elements_differ(
        int $size,
        #[ForAllExternal(RaytracerGenerators::class, 'nonZeroCoordinates')]
        float $difference,
    ): void {
        $rows   = $this->draw(RaytracerGenerators::rowsOfSize($size), 'rows');
        $row    = $this->draw(Generators::integers(0, $size - 1), 'row');
        $column = $this->draw(Generators::integers(0, $size - 1), 'column');

        $matrix = Matrix::fromArray($rows);
        $same   = Matrix::fromArray($rows);

        $rows[$row][$column] += $difference;

        $other = Matrix::fromArray($rows);

        $this->assertTrue($matrix->equalTo($same));
        $this->assertFalse($matrix->equalTo($other));
        $this->assertFalse($other->equalTo($matrix));
        $this->assertFalse(Matrix::identity($size)->equalTo(Matrix::identity($size + 1)));
        $this->assertFalse(Matrix::identity($size + 1)->equalTo(Matrix::identity($size)));
    }

    /**
     * @param int<1, 4>      $size
     * @param positive-float $delta
     */
    #[Property]
    public function test_matrices_are_equal_when_their_elements_differ_by_no_more_than_the_delta(
        int $size,
        #[ForAllExternal(RaytracerGenerators::class, 'positiveCoordinates')]
        float $delta,
        bool $negative,
    ): void {
        $rows   = $this->draw(RaytracerGenerators::rowsOfSize($size), 'rows');
        $row    = $this->draw(Generators::integers(0, $size - 1), 'row');
        $column = $this->draw(Generators::integers(0, $size - 1), 'column');

        $matrix = Matrix::fromArray($rows);

        $rows[$row][$column] += $negative ? -$delta : $delta;

        $other = Matrix::fromArray($rows);

        $this->assertTrue($matrix->equalTo($other, $delta));
        $this->assertTrue($other->equalTo($matrix, $delta));
        $this->assertFalse($matrix->equalTo($other, $delta / 2));
        $this->assertFalse($other->equalTo($matrix, $delta / 2));
    }

    /**
     * @param int<1, 4>    $size
     * @param int<-40, 40> $exponent
     */
    #[Property]
    public function test_dividing_all_elements_of_a_matrix_by_a_number_does_not_change_whether_it_is_invertible(int $size, int $exponent): void
    {
        $invertible = $this->draw(RaytracerGenerators::invertibleMatricesOfSize($size), 'invertible matrix');
        $rows       = $this->draw(RaytracerGenerators::rowsOfSize($size), 'rows of a matrix that is not invertible');

        // A matrix with a row that is the sum of all of its rows but the
        // first one is not invertible
        $rows[0] = array_fill(0, $size, 0.0);

        for ($i = 1; $i < $size; $i++) {
            for ($j = 0; $j < $size; $j++) {
                $rows[0][$j] += $rows[$i][$j];
            }
        }

        $notInvertible = Matrix::fromArray($rows);

        $this->assertTrue($invertible->invertible());
        $this->assertFalse($notInvertible->invertible());
        $this->assertTrue($invertible->divideAllElementsBy(2 ** $exponent)->invertible());
        $this->assertFalse($notInvertible->divideAllElementsBy(2 ** $exponent)->invertible());
    }

    #[TestWith([1000000.0], 'small elements')]
    #[TestWith([0.000001], 'large elements')]
    public function test_whether_a_matrix_is_invertible_does_not_depend_on_the_magnitude_of_its_elements(float $divisor): void
    {
        $invertible = Matrix::fromArray(
            [
                [1.0, 2.0, 3.0],
                [0.0, 1.0, 4.0],
                [5.0, 6.0, 0.0],
            ],
        );

        $notInvertible = Matrix::fromArray(
            [
                [0.1, 0.2, 0.3],
                [0.4, 0.5, 0.6],
                [0.7 * 0.1 + 0.8 * 0.4, 0.7 * 0.2 + 0.8 * 0.5, 0.7 * 0.3 + 0.8 * 0.6],
            ],
        );

        $this->assertTrue($invertible->divideAllElementsBy($divisor)->invertible());
        $this->assertFalse($notInvertible->divideAllElementsBy($divisor)->invertible());
    }

    /**
     * @param int<1, 4> $numberOfRows
     */
    #[Property]
    public function test_rows_that_do_not_all_have_as_many_elements_as_there_are_rows_do_not_describe_a_matrix(int $numberOfRows): void
    {
        $row              = $this->draw(Generators::integers(0, $numberOfRows - 1), 'row');
        $numberOfElements = $this->draw(
            Generators::oneOf(
                Generators::integers(0, $numberOfRows - 1),
                Generators::integers($numberOfRows + 1, $numberOfRows + 3),
            ),
            'number of elements of that row',
        );

        $rows       = array_fill(0, $numberOfRows, array_fill(0, $numberOfRows, 0.0));
        $rows[$row] = array_fill(0, $numberOfElements, 0.0);

        $this->expectException(InvalidArgumentException::class);

        /* @noinspection UnusedFunctionResultInspection */
        Matrix::fromArray($rows);
    }
}
