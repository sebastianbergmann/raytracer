<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\ForAllExternal;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Property;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\Attributes\UseGenerators;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Point::class)]
#[UsesClass(Vector::class)]
#[UseGenerators(RaytracerGenerators::class)]
#[Group('math')]
#[Small]
final class PointTest extends TestCase
{
    public function test_has_coordinates(): void
    {
        $p = Point::from(4.3, -4.2, 3.1);

        $this->assertSame(4.3, $p->x);
        $this->assertSame(-4.2, $p->y);
        $this->assertSame(3.1, $p->z);
    }

    public function test_a_vector_can_be_added_to_a_point(): void
    {
        $p = Point::from(3.0, -2.0, 5.0)->plus(Vector::from(-2.0, 3.0, 1.0));

        $this->assertSame(1.0, $p->x);
        $this->assertSame(1.0, $p->y);
        $this->assertSame(6.0, $p->z);
    }

    public function test_a_vector_can_be_subtracted_from_a_point(): void
    {
        $p = Point::from(3.0, 2.0, 1.0)->minus(Vector::from(5.0, 6.0, 7.0));

        $this->assertSame(-2.0, $p->x);
        $this->assertSame(-4.0, $p->y);
        $this->assertSame(-6.0, $p->z);
    }

    public function test_the_vector_from_a_point_to_another_point_can_be_calculated(): void
    {
        $v = Point::from(5.0, 6.0, 7.0)->vectorTo(Point::from(3.0, 2.0, 1.0));

        $this->assertSame(-2.0, $v->x);
        $this->assertSame(-4.0, $v->y);
        $this->assertSame(-6.0, $v->z);
    }

    public function test_two_points_can_be_compared(): void
    {
        $p = Point::from(0.0, 0.0, 0.0);

        $this->assertTrue($p->equalTo($p));
        $this->assertFalse($p->equalTo(Point::from(1.0, 0.0, 0.0)));
        $this->assertFalse($p->equalTo(Point::from(0.0, 1.0, 0.0)));
        $this->assertFalse($p->equalTo(Point::from(0.0, 0.0, 1.0)));
    }

    #[Property]
    public function test_the_vector_from_a_point_to_another_point_leads_to_this_point(Point $p, Point $q): void
    {
        $this->assertEquals($q, $p->plus($p->vectorTo($q)));
        $this->assertEquals($p->vectorTo($q), $q->vectorTo($p)->negate());
        $this->assertEquals(Vector::from(0, 0, 0), $p->vectorTo($p));
    }

    #[Property]
    public function test_adding_vectors_one_after_the_other_is_adding_their_sum(Point $p, Vector $u, Vector $v): void
    {
        $this->assertEquals($p->plus($u->plus($v)), $p->plus($u)->plus($v));
        $this->assertEquals($p, $p->plus(Vector::from(0, 0, 0)));
    }

    #[Property]
    public function test_subtraction_undoes_addition(Point $p, Vector $v): void
    {
        $this->assertEquals($p, $p->plus($v)->minus($v));
        $this->assertEquals($p->minus($v), $p->plus($v->negate()));
    }

    /**
     * @param int<0, 2> $coordinate
     */
    #[Property]
    public function test_points_are_equal_exactly_when_none_of_their_coordinates_differ(
        Point $p,
        int $coordinate,
        #[ForAllExternal(RaytracerGenerators::class, 'nonZeroCoordinates')]
        float $difference,
    ): void {
        $coordinates = [$p->x, $p->y, $p->z];

        $same = Point::from(...$coordinates);

        $coordinates[$coordinate] += $difference;

        $other = Point::from(...$coordinates);

        $this->assertTrue($p->equalTo($same));
        $this->assertTrue($same->equalTo($p));
        $this->assertFalse($p->equalTo($other));
        $this->assertFalse($other->equalTo($p));
    }

    /**
     * @param positive-float $delta
     */
    #[Property]
    public function test_points_are_equal_when_their_coordinates_differ_by_no_more_than_the_delta(
        Point $p,
        #[ForAllExternal(RaytracerGenerators::class, 'positiveCoordinates')]
        float $delta,
        bool $negative,
    ): void {
        $difference = $negative ? -$delta : $delta;

        foreach ([[1, 0, 0], [0, 1, 0], [0, 0, 1]] as [$x, $y, $z]) {
            $other = $p->plus(Vector::from($x * $difference, $y * $difference, $z * $difference));

            $this->assertTrue($p->equalTo($other, $delta));
            $this->assertTrue($other->equalTo($p, $delta));
            $this->assertFalse($p->equalTo($other, $delta / 2));
            $this->assertFalse($other->equalTo($p, $delta / 2));
        }
    }
}
