<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

final readonly class PointLight
{
    private Point $position;
    private Color $intensity;

    public static function from(Point $position, Color $intensity): self
    {
        return new self($position, $intensity);
    }

    private function __construct(Point $position, Color $intensity)
    {
        $this->position  = $position;
        $this->intensity = $intensity;
    }

    public function position(): Point
    {
        return $this->position;
    }

    public function intensity(): Color
    {
        return $this->intensity;
    }
}
