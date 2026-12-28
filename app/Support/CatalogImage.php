<?php

namespace App\Support;

class CatalogImage
{
    public static function url(?string $value): ?string
    {
        if (!filled($value)) {
            return null;
        }

        $value = str_replace('\\', '/', trim($value));
        $parts = parse_url($value);
        if ($parts === false) {
            return null;
        }

        $path = rawurldecode($parts['path'] ?? '');
        if (preg_match('~(?:^|/)((?:gambar_wisata|gambar_penginapan|gambar_guide|storage)/.+)$~', $path, $matches)
            && !in_array('..', explode('/', $matches[1]), true)
            && (!isset($parts['host']) || is_file(public_path($matches[1])))) {
            return url(implode('/', array_map('rawurlencode', explode('/', $matches[1]))));
        }

        if (in_array($parts['scheme'] ?? null, ['http', 'https'], true)) {
            return $value;
        }

        return $path === '' ? null : url(implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/')))));
    }
}
