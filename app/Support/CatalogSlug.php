<?php

namespace App\Support;

use Illuminate\Support\Str;

class CatalogSlug
{
    public static function make(?string $value): string
    {
        // A slash is part of a name, so encode it as an underscore in the URL
        // instead of allowing it to become another route segment.
        return str_replace('-slash-', '_', Str::slug(str_replace('/', '-slash-', (string) $value)));
    }
}
