<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Small;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Point::class)]
#[UsesClass(Vector::class)]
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
}
