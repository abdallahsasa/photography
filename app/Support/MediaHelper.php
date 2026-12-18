<?php

namespace App\Support;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaHelper
{
    /**
     * Safely return a generated conversion URL, falling back to the original URL
     * when the conversion has not been generated yet.
     */
    public static function url(?Media $media, string $conversion = ''): ?string
    {
        if (! $media) {
            return null;
        }

        if ($conversion !== '' && $media->hasGeneratedConversion($conversion)) {
            return $media->getUrl($conversion);
        }

        return $media->getUrl();
    }
}
