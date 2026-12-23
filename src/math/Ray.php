<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

final readonly class Ray
{
    private Point $origin;
    private Vector $direction;

    /**
     * @throws InvalidArgumentException
     */
    public static function from(Point $origin, Vector $direction): self
    {
        if ($direction->magnitude() === 0.0) {
            throw new InvalidArgumentException(
                'The direction of a ray must have a magnitude greater than zero',
            );
        }

        return new self($origin, $direction);
    }

    private function __construct(Point $origin, Vector $direction)
    {
        $this->origin    = $origin;
        $this->direction = $direction;
    }

    public function origin(): Point
    {
        return $this->origin;
    }

    public function direction(): Vector
    {
        return $this->direction;
    }

    public function position(float $t): Point
    {
        return $this->origin->plus($this->direction->multiplyBy($t));
    }

    /**
     * @throws InvalidArgumentException
     * @throws RuntimeException
     */
    public function transform(Matrix $m): self
    {
        return self::from(
            $m->transformPoint($this->origin),
            $m->transformVector($this->direction),
        );
    }
}
