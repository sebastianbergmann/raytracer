<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

final readonly class PreparedComputation
{
    private float $t;
    private Shape $shape;
    private Point $point;
    private Point $overPoint;
    private Vector $eye;
    private Vector $normal;
    private bool $inside;

    public function __construct(float $t, Shape $shape, Point $point, Point $overPoint, Vector $eye, Vector $normal, bool $inside)
    {
        $this->t         = $t;
        $this->shape     = $shape;
        $this->point     = $point;
        $this->overPoint = $overPoint;
        $this->eye       = $eye;
        $this->normal    = $normal;
        $this->inside    = $inside;
    }

    public function t(): float
    {
        return $this->t;
    }

    public function shape(): Shape
    {
        return $this->shape;
    }

    public function point(): Point
    {
        return $this->point;
    }

    public function overPoint(): Point
    {
        return $this->overPoint;
    }

    public function eye(): Vector
    {
        return $this->eye;
    }

    public function normal(): Vector
    {
        return $this->normal;
    }

    public function inside(): bool
    {
        return $this->inside;
    }
}
