<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use const NAN;
use function abs;
use function is_finite;
use function sqrt;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\ForAllExternal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Property;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\Attributes\UseGenerators;
use PHPUnit\Framework\TestCase;

#[CoversClass(Vector::class)]
#[UseGenerators(RaytracerGenerators::class)]
#[Group('math')]
#[Small]
final class VectorTest extends TestCase
{
    /**
     * @return non-empty-list<array{0: float, 1: float, 2: float, 3: float}>
     */
    public static function magnitudeProvider(): array
    {
        return [
            [1.0, 1.0, 0.0, 0.0],
            [1.0, 0.0, 1.0, 0.0],
            [1.0, 0.0, 0.0, 1.0],
            [sqrt(14), 1.0, 2.0, 3.0],
            [sqrt(14), -1.0, -2.0, -3.0],
        ];
    }

    /**
     * @return non-empty-list<array{0: float, 1: float, 2: float, 3: float}>
     */
    public static function normalizationProvider(): array
    {
        return [
            [4.0, 0.0, 0.0, 1.0, 0.0, 0.0],
            [1.0, 2.0, 3.0, 1 / sqrt(14), 2 / sqrt(14), 3 / sqrt(14)],
        ];
    }

    public function test_has_coordinates(): void
    {
        $v = Vector::from(4.3, -4.2, 3.1);

        $this->assertSame(4.3, $v->x);
        $this->assertSame(-4.2, $v->y);
        $this->assertSame(3.1, $v->z);
    }

    public function test_a_vector_can_be_added_to_another_vector(): void
    {
        $v1 = Vector::from(3.0, -2.0, 5.0);
        $v2 = Vector::from(-2.0, 3.0, 1.0);

        $v3 = $v1->plus($v2);

        $this->assertSame(1.0, $v3->x);
        $this->assertSame(1.0, $v3->y);
        $this->assertSame(6.0, $v3->z);
    }

    public function test_a_vector_can_be_subtracted_from_another_vector(): void
    {
        $v1 = Vector::from(3.0, 2.0, 1.0);
        $v2 = Vector::from(5.0, 6.0, 7.0);

        $v3 = $v1->minus($v2);

        $this->assertSame(-2.0, $v3->x);
        $this->assertSame(-4.0, $v3->y);
        $this->assertSame(-6.0, $v3->z);
    }

    public function test_can_be_negated(): void
    {
        $v1 = Vector::from(1.0, -2.0, 3.0);

        $v2 = $v1->negate();

        $this->assertSame(-1.0, $v2->x);
        $this->assertSame(2.0, $v2->y);
        $this->assertSame(-3.0, $v2->z);
    }

    public function test_can_be_multiplied_by_a_scalar(): void
    {
        $v1 = Vector::from(1.0, -2.0, 3.0);

        $v2 = $v1->multiplyBy(3.5);

        $this->assertSame(3.5, $v2->x);
        $this->assertSame(-7.0, $v2->y);
        $this->assertSame(10.5, $v2->z);
    }

    public function test_can_be_divided_by_a_scalar(): void
    {
        $v1 = Vector::from(1.0, -2.0, 3.0);

        $v2 = $v1->divideBy(2.0);

        $this->assertSame(0.5, $v2->x);
        $this->assertSame(-1.0, $v2->y);
        $this->assertSame(1.5, $v2->z);
    }

    #[DataProvider('magnitudeProvider')]
    #[TestDox('The magnitude of vector ($x, $y, $z) is calculated to be $magnitude')]
    public function test_the_magnitude_of_a_vector_can_be_calculated(float $magnitude, float $x, float $y, float $z): void
    {
        $this->assertSame($magnitude, Vector::from($x, $y, $z)->magnitude());
    }

    #[DataProvider('normalizationProvider')]
    #[TestDox('The vector ($x1, $y1, $z1) is normalized to ($x2, $y2, $z2)')]
    public function test_a_vector_can_be_normalized(float $x1, float $y1, float $z1, float $x2, float $y2, float $z2): void
    {
        $n = Vector::from($x1, $y1, $z1)->normalize();

        $this->assertSame($x2, $n->x);
        $this->assertSame($y2, $n->y);
        $this->assertSame($z2, $n->z);
        $this->assertSame(1.0, $n->magnitude());
    }

    public function test_the_dot_product_of_two_vectors_can_be_calculated(): void
    {
        $a = Vector::from(1.0, 2.0, 3.0);
        $b = Vector::from(2.0, 3.0, 4.0);

        $this->assertSame(20.0, $a->dot($b));
    }

    public function test_the_cross_product_of_two_vectors_can_be_calculated(): void
    {
        $a = Vector::from(1.0, 2.0, 3.0);
        $b = Vector::from(2.0, 3.0, 4.0);

        $ab = $a->cross($b);
        $this->assertSame(-1.0, $ab->x);
        $this->assertSame(2.0, $ab->y);
        $this->assertSame(-1.0, $ab->z);

        $ba = $b->cross($a);
        $this->assertSame(1.0, $ba->x);
        $this->assertSame(-2.0, $ba->y);
        $this->assertSame(1.0, $ba->z);
    }

    public function test_two_vectors_can_be_compared(): void
    {
        $v = Vector::from(0.0, 0.0, 0.0);

        $this->assertTrue($v->equalTo($v));
        $this->assertFalse($v->equalTo(Vector::from(1.0, 0.0, 0.0)));
        $this->assertFalse($v->equalTo(Vector::from(0.0, 1.0, 0.0)));
        $this->assertFalse($v->equalTo(Vector::from(0.0, 0.0, 1.0)));
    }

    #[TestDox('Reflecting a vector approaching at 45°')]
    public function test_reflecting_a_vector_approaching_at_45_degrees(): void
    {
        $v = Vector::from(1, -1, 0);
        $n = Vector::from(0, 1, 0);

        $r = $v->reflect($n);

        $this->assertTrue($r->equalTo(Vector::from(1, 1, 0)));
    }

    public function test_reflecting_a_vector_off_a_slanted_surface(): void
    {
        $v = Vector::from(0, -1, 0);
        $n = Vector::from(sqrt(2) / 2, sqrt(2) / 2, 0);

        $r = $v->reflect($n);

        $this->assertTrue($r->equalTo(Vector::from(1, 0, 0)));
    }

    #[Property]
    public function test_addition_is_commutative_and_associative(
        Vector $a,
        Vector $b,
        Vector $c,
    ): void {
        $this->assertEquals($a->plus($b), $b->plus($a));
        $this->assertEquals($a->plus($b)->plus($c), $a->plus($b->plus($c)));
        $this->assertEquals($a, $a->plus(Vector::from(0, 0, 0)));
    }

    #[Property]
    public function test_subtraction_undoes_addition(
        Vector $a,
        Vector $b,
    ): void {
        $this->assertEquals($a, $a->plus($b)->minus($b));
        $this->assertEquals($a->minus($b), $a->plus($b->negate()));
    }

    #[Property]
    public function test_negating_twice_gives_back_the_vector_and_a_vector_and_its_negation_cancel_out(
        Vector $v,
    ): void {
        $this->assertEquals($v, $v->negate()->negate());
        $this->assertEquals(Vector::from(0, 0, 0), $v->plus($v->negate()));
    }

    #[Property]
    public function test_multiplication_by_a_scalar_distributes_over_addition(
        Vector $a,
        Vector $b,
        #[ForAllExternal(RaytracerGenerators::class, 'coordinates')]
        float $factor,
    ): void {
        $this->assertEquals(
            $a->plus($b)->multiplyBy($factor),
            $a->multiplyBy($factor)->plus($b->multiplyBy($factor)),
        );
    }

    #[Property]
    public function test_division_by_a_scalar_undoes_multiplication_by_it(
        Vector $v,
        #[ForAllExternal(RaytracerGenerators::class, 'nonZeroCoordinates')]
        float $factor,
    ): void {
        $this->assertEquals($v, $v->multiplyBy($factor)->divideBy($factor));
    }

    #[Property]
    public function test_no_vector_can_be_divided_by_zero(
        Vector $v,
    ): void {
        $this->expectException(RuntimeException::class);

        /* @noinspection UnusedFunctionResultInspection */
        $v->divideBy(0.0);
    }

    #[Property]
    public function test_the_dot_product_is_commutative_and_bilinear(
        Vector $a,
        Vector $b,
        Vector $c,
        #[ForAllExternal(RaytracerGenerators::class, 'coordinates')]
        float $factor,
    ): void {
        $this->assertSame($a->dot($b), $b->dot($a));
        $this->assertSame($a->dot($c) + $b->dot($c), $a->plus($b)->dot($c));
        $this->assertSame($factor * $a->dot($b), $a->multiplyBy($factor)->dot($b));
    }

    #[Property]
    public function test_the_cross_product_is_anticommutative_and_orthogonal_to_its_operands(
        Vector $a,
        Vector $b,
    ): void {
        $product = $a->cross($b);

        $this->assertEquals($product, $b->cross($a)->negate());
        $this->assertEquals(Vector::from(0, 0, 0), $a->cross($a));
        $this->assertEqualsWithDelta(0.0, $product->dot($a), 0.0);
        $this->assertEqualsWithDelta(0.0, $product->dot($b), 0.0);
    }

    #[Property]
    public function test_the_magnitude_is_a_norm(
        Vector $a,
        Vector $b,
        #[ForAllExternal(RaytracerGenerators::class, 'coordinates')]
        float $factor,
    ): void {
        $this->assertGreaterThanOrEqual(0.0, $a->magnitude());
        $this->assertEqualsWithDelta($a->dot($a), $a->magnitude() ** 2, 0.000001);
        $this->assertEqualsWithDelta(abs($factor) * $a->magnitude(), $a->multiplyBy($factor)->magnitude(), 0.000001);
        $this->assertLessThanOrEqual($a->magnitude() + $b->magnitude() + 0.000001, $a->plus($b)->magnitude());
    }

    #[Property]
    public function test_a_normalized_vector_has_magnitude_one_and_the_direction_of_the_vector(
        #[ForAllExternal(RaytracerGenerators::class, 'nonZeroVectors')]
        Vector $v,
    ): void {
        $n = $v->normalize();

        $this->assertEqualsWithDelta(1.0, $n->magnitude(), 0.000000000001);
        $this->assertEqualsWithDelta($n, $n->normalize(), 0.000000000001);
        $this->assertEqualsWithDelta($v, $n->multiplyBy($v->magnitude()), 0.000000001);
    }

    #[TestWith([0.0, 0.0, 0.0], 'zero vector')]
    #[TestWith([1e-200, 0.0, 0.0], 'magnitude underflows to zero')]
    #[TestWith([1e200, 0.0, 0.0], 'magnitude overflows to infinity')]
    #[TestWith([NAN, 0.0, 0.0], 'magnitude is not a number')]
    public function test_a_vector_without_a_usable_magnitude_cannot_be_normalized(float $x, float $y, float $z): void
    {
        $v = Vector::from($x, $y, $z);

        $this->expectException(RuntimeException::class);

        /* @noinspection UnusedFunctionResultInspection */
        $v->normalize();
    }

    #[Property]
    public function test_reflecting_twice_gives_back_the_vector_and_reflection_preserves_the_magnitude(
        Vector $v,
        #[ForAllExternal(RaytracerGenerators::class, 'unitVectors')]
        Vector $normal,
    ): void {
        $reflected = $v->reflect($normal);

        $this->assertEqualsWithDelta($v, $reflected->reflect($normal), 0.00000001);
        $this->assertEqualsWithDelta($v->magnitude(), $reflected->magnitude(), 0.00000001);
        $this->assertEqualsWithDelta(-$v->dot($normal), $reflected->dot($normal), 0.00000001);
    }

    /**
     * @param int<0, 2> $coordinate
     */
    #[Property]
    public function test_vectors_are_equal_exactly_when_none_of_their_coordinates_differ(
        Vector $v,
        int $coordinate,
        #[ForAllExternal(RaytracerGenerators::class, 'nonZeroCoordinates')]
        float $difference,
    ): void {
        $coordinates = [$v->x, $v->y, $v->z];

        $same = Vector::from(...$coordinates);

        $coordinates[$coordinate] += $difference;

        $other = Vector::from(...$coordinates);

        $this->assertTrue($v->equalTo($same));
        $this->assertTrue($same->equalTo($v));
        $this->assertFalse($v->equalTo($other));
        $this->assertFalse($other->equalTo($v));
    }

    /**
     * @param positive-float $delta
     */
    #[Property]
    public function test_vectors_are_equal_when_their_coordinates_differ_by_no_more_than_the_delta(
        Vector $v,
        #[ForAllExternal(RaytracerGenerators::class, 'positiveCoordinates')]
        float $delta,
        bool $negative,
    ): void {
        $difference = $negative ? -$delta : $delta;

        foreach ([[1, 0, 0], [0, 1, 0], [0, 0, 1]] as [$x, $y, $z]) {
            $other = Vector::from(
                $v->x + $x * $difference,
                $v->y + $y * $difference,
                $v->z + $z * $difference,
            );

            $this->assertTrue($v->equalTo($other, $delta));
            $this->assertTrue($other->equalTo($v, $delta));
            $this->assertFalse($v->equalTo($other, $delta / 2));
            $this->assertFalse($other->equalTo($v, $delta / 2));
        }
    }

    #[Property]
    public function test_vectors_of_any_finite_floats_are_either_operated_on_or_rejected(float $x, float $y, float $z, float $factor): void
    {
        $v = Vector::from($x, $y, $z);

        $this->assertEquals($v, $v->negate()->negate());
        $this->assertGreaterThanOrEqual(0.0, $v->magnitude());
        $this->assertSame($v->dot($v), $v->multiplyBy(1.0)->dot($v));

        try {
            $this->assertGreaterThan(0.0, $v->normalize()->magnitude());
        } catch (RuntimeException) {
            $this->assertFalse($v->magnitude() > 0.0 && is_finite($v->magnitude()));
        }

        try {
            /* @noinspection UnusedFunctionResultInspection */
            $v->divideBy($factor);

            $this->assertNotEqualsWithDelta(0.0, $factor, 0.0);
        } catch (RuntimeException) {
            $this->assertEqualsWithDelta(0.0, $factor, 0.0);
        }
    }
}
