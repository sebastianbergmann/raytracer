<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use const NAN;
use function sqrt;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

#[CoversClass(Vector::class)]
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
}
