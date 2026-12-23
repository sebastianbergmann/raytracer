<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

abstract class Shape
{
    private Matrix $transform;
    private Material $material;

    public static function default(): static
    {
        return self::from(
            Matrix::identity(4),
            Material::default(),
        );
    }

    public static function from(Matrix $transform, Material $material): static
    {
        return new static($transform, $material);
    }

    final protected function __construct(Matrix $transform, Material $material)
    {
        $this->transform = $transform;
        $this->material  = $material;
    }

    public function transform(): Matrix
    {
        return $this->transform;
    }

    public function setTransform(Matrix $transform): void
    {
        $this->transform = $transform;
    }

    public function material(): Material
    {
        return $this->material;
    }

    public function setMaterial(Material $material): void
    {
        $this->material = $material;
    }

    /**
     * @throws RuntimeException
     */
    public function intersect(Ray $ray): IntersectionCollection
    {
        $localRay = $ray->transform($this->transform->inverse());

        return $this->localIntersect($localRay);
    }

    /**
     * @throws RuntimeException
     */
    public function normalAt(Point $worldPoint): Vector
    {
        $localPoint  = $this->transform->inverse()->transformPoint($worldPoint);
        $localNormal = $this->localNormalAt($localPoint);
        $worldNormal = $this->transform->inverse()->transpose()->transformVector($localNormal);

        return $worldNormal->normalize();
    }

    abstract public function localIntersect(Ray $ray): IntersectionCollection;

    abstract public function localNormalAt(Point $point): Vector;
}
