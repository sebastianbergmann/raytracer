<?php declare(strict_types=1);
namespace SebastianBergmann\Raytracer;

use function tan;

final class Camera
{
    /**
     * @var positive-int
     */
    private readonly int $horizontalSize;

    /**
     * @var positive-int
     */
    private readonly int $verticalSize;
    private readonly float $fieldOfView;
    private Matrix $transform;
    private readonly float $halfView;
    private readonly float $aspect;
    private readonly float $cameraHalfWidth;
    private readonly float $cameraHalfHeight;
    private readonly float $pixelSize;

    /**
     * @param positive-int $horizontalSize
     * @param positive-int $verticalSize
     */
    public static function from(int $horizontalSize, int $verticalSize, float $fieldOfView): self
    {
        return new self($horizontalSize, $verticalSize, $fieldOfView, Matrix::identity(4));
    }

    /**
     * @param positive-int $horizontalSize
     * @param positive-int $verticalSize
     */
    private function __construct(int $horizontalSize, int $verticalSize, float $fieldOfView, Matrix $transform)
    {
        $this->horizontalSize = $horizontalSize;
        $this->verticalSize   = $verticalSize;
        $this->fieldOfView    = $fieldOfView;
        $this->transform      = $transform;

        $this->halfView = tan($this->fieldOfView / 2);
        $this->aspect   = $this->horizontalSize / $this->verticalSize;

        if ($this->aspect >= 1) {
            $this->cameraHalfWidth  = $this->halfView;
            $this->cameraHalfHeight = $this->halfView / $this->aspect;
        } else {
            $this->cameraHalfWidth  = $this->halfView * $this->aspect;
            $this->cameraHalfHeight = $this->halfView;
        }

        $this->pixelSize = ($this->cameraHalfWidth * 2) / $this->horizontalSize;
    }

    /**
     * @return positive-int
     */
    public function horizontalSize(): int
    {
        return $this->horizontalSize;
    }

    /**
     * @return positive-int
     */
    public function verticalSize(): int
    {
        return $this->verticalSize;
    }

    public function fieldOfView(): float
    {
        return $this->fieldOfView;
    }

    public function transform(): Matrix
    {
        return $this->transform;
    }

    public function halfView(): float
    {
        return $this->halfView;
    }

    public function aspect(): float
    {
        return $this->aspect;
    }

    public function cameraHalfWidth(): float
    {
        return $this->cameraHalfWidth;
    }

    public function cameraHalfHeight(): float
    {
        return $this->cameraHalfHeight;
    }

    public function pixelSize(): float
    {
        return $this->pixelSize;
    }

    public function setTransform(Matrix $transform): void
    {
        $this->transform = $transform;
    }

    /**
     * @throws RuntimeException
     */
    public function rayForPixel(int $px, int $py): Ray
    {
        $xOffset = ($px + 0.5) * $this->pixelSize;
        $yOffset = ($py + 0.5) * $this->pixelSize;

        $worldX = $this->cameraHalfWidth - $xOffset;
        $worldY = $this->cameraHalfHeight - $yOffset;

        $inverse   = $this->transform->inverse();
        $pixel     = $inverse->transformPoint(Point::from($worldX, $worldY, -1));
        $origin    = $inverse->transformPoint(Point::from(0, 0, 0));
        $direction = $origin->vectorTo($pixel)->normalize();

        return Ray::from($origin, $direction);
    }

    public function render(World $world): Canvas
    {
        $canvas = Canvas::from($this->horizontalSize, $this->verticalSize, Color::from(0, 0, 0));

        for ($y = 1; $y <= $this->verticalSize; $y++) {
            for ($x = 1; $x <= $this->horizontalSize; $x++) {
                // The pixels of a canvas are numbered starting with one,
                // the pixels that rays are cast for starting with zero
                $ray   = $this->rayForPixel($x - 1, $y - 1);
                $color = $world->colorAt($ray);
                $canvas->writePixel($x, $y, $color);
            }
        }

        return $canvas;
    }
}
