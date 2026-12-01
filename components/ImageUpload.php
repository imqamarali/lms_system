<?php

namespace app\components;

/**
 * Decides an uploaded picture's type from its bytes, never from the file name
 * or the Content-Type header, which the browser controls.
 */
class ImageUpload
{
    const EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    /** Returns the real MIME type, or null when the file is not a supported image. */
    public static function mimeType($path)
    {
        $info = @getimagesize($path);
        $mime = $info['mime'] ?? null;
        return isset(self::EXTENSIONS[$mime]) ? $mime : null;
    }
}
