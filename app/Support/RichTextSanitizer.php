<?php

namespace App\Support;

use Stevebauman\Purify\Facades\Purify;

/**
 * Server-side HTML sanitizer for rich text (HTMLPurifier via stevebauman/purify).
 * Rules live in config/editor.php => 'purifier'.
 */
class RichTextSanitizer
{
    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $clean = Purify::clean($html, config('editor.purifier'));

        // Treat visually empty content as empty
        $text = trim(strip_tags(str_replace(['&nbsp;', "\xC2\xA0"], ' ', $clean)));
        if ($text === '' && ! preg_match('/<(img|hr)\b/i', $clean)) {
            return '';
        }

        return $clean;
    }
}
