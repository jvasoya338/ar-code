<?php

namespace App\Services;

class ImageTo3DService
{
    public function generateFromImage(string $imagePath): array
    {
        throw new \RuntimeException('Image-to-3D provider is not configured.');
    }
}
