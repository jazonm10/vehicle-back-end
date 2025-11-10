<?php

namespace App\MediaLibrary\PathGenerators;

use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class CustomPathGenerator implements PathGenerator
{
    public function getPath(Media $media): string
    {
        // Example: profile/123/
        return strtolower(class_basename($media->model_type)) . '/' . $media->model_id . '/';
    }

    public function getPathForConversions(Media $media): string
    {
        // Store conversions (e.g. thumbnails) in the same folder
        return $this->getPath($media) . 'conversions/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getPath($media) . 'responsive/';
    }
}
