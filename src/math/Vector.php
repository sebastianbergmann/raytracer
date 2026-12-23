<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use function abs;
use function is_finite;
use function sqrt;

final readonly class Vector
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

    public function plus(self $that): self
    {
        return new self(
            $this->x + $that->x,
            $this->y + $that->y,
            $this->z + $that->z,
        );
    }

    public function minus(self $that): self
    {
        return new self(
            $this->x - $that->x,
            $this->y - $that->y,
            $this->z - $that->z,
        );
    }

    public function negate(): self
    {
        return new self(
            -1 * $this->x,
            -1 * $this->y,
            -1 * $this->z,
        );
    }

    public function multiplyBy(float $factor): self
    {
        return new self(
            $factor * $this->x,
            $factor * $this->y,
            $factor * $this->z,
        );
    }

    /**
     * @throws RuntimeException
     */
    public function divideBy(float $divisor): self
    {
        if ($divisor === 0.0) {
            throw new RuntimeException(
                'Cannot divide vector by zero',
            );
        }

        return new self(
            $this->x / $divisor,
            $this->y / $divisor,
            $this->z / $divisor,
        );
    }

    public function magnitude(): float
    {
        return sqrt($this->x ** 2 + $this->y ** 2 + $this->z ** 2);
    }

    /**
     * @throws RuntimeException
     */
    public function normalize(): self
    {
        $magnitude = $this->magnitude();

        if ($magnitude === 0.0 || !is_finite($magnitude)) {
            throw new RuntimeException(
                'Cannot normalize vector that does not have a finite magnitude greater than zero',
            );
        }

        return new self(
            $this->x / $magnitude,
            $this->y / $magnitude,
            $this->z / $magnitude,
        );
    }

    public function dot(self $that): float
    {
        return $this->x * $that->x +
               $this->y * $that->y +
               $this->z * $that->z;
    }

    public function cross(self $that): self
    {
        return new self(
            $this->y * $that->z - $this->z * $that->y,
            $this->z * $that->x - $this->x * $that->z,
            $this->x * $that->y - $this->y * $that->x,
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

    public function reflect(self $normal): self
    {
        return $this->minus($normal->multiplyBy(2 * $this->dot($normal)));
    }
}
