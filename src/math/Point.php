<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use function abs;

final readonly class Point
{
    public float $x;
    public float $y;
    public float $z;

    public static function from(float $x, float $y, float $z): self
    {
        return new self($x, $y, $z);
    }

    private function __construct(float $x, float $y, float $z)
    {
        $this->x = $x;
        $this->y = $y;
        $this->z = $z;
    }

    public function plus(Vector $vector): self
    {
        return new self(
            $this->x + $vector->x,
            $this->y + $vector->y,
            $this->z + $vector->z,
        );
    }

    public function minus(Vector $vector): self
    {
        return new self(
            $this->x - $vector->x,
            $this->y - $vector->y,
            $this->z - $vector->z,
        );
    }

    public function vectorTo(self $that): Vector
    {
        return Vector::from(
            $that->x - $this->x,
            $that->y - $this->y,
            $that->z - $this->z,
        );
    }

    /**
     * @param non-negative-float $delta
     */
    public function equalTo(self $that, float $delta = 0.00000000000001): bool
    {
        if (abs($this->x - $that->x) > $delta) {
            return false;
        }

        if (abs($this->y - $that->y) > $delta) {
            return false;
        }

        if (abs($this->z - $that->z) > $delta) {
            return false;
        }

        return true;
    }
}
