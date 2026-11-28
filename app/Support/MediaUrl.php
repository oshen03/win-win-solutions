<?php

namespace App\Support;

final class MediaUrl
{
    /**
     * Ensure any local or external asset/media path is returned as a
     * fully-qualified, properly URL-encoded absolute URL.
     */
    public static function absolute(?string $path, string $fallback = 'img/win win solutions.png'): string
    {
        $target = trim((string) $path);

        if ($target === '') {
            $target = $fallback;
        }

        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            return self::encodeUrlPath($target);
        }

        $cleanPath = ltrim($target, '/\\');
        $cleanPath = str_replace('\\', '/', $cleanPath);

        $encodedPath = implode(
            '/',
            array_map(static fn (string $segment): string => rawurlencode(rawurldecode($segment)), explode('/', $cleanPath))
        );

        return rtrim(url('/'), '/') . '/' . $encodedPath;
    }

    private static function encodeUrlPath(string $url): string
    {
        $parts = parse_url($url);
        if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
            return $url;
        }

        $scheme = $parts['scheme'];
        $host = $parts['host'];
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';
        $path = $parts['path'] ?? '';

        if ($path !== '') {
            $segments = explode('/', $path);
            $path = implode(
                '/',
                array_map(
                    static fn (string $segment): string => $segment === '' ? '' : rawurlencode(rawurldecode($segment)),
                    $segments
                )
            );
        }

        $query = isset($parts['query']) ? '?' . $parts['query'] : '';
        $fragment = isset($parts['fragment']) ? '#' . $parts['fragment'] : '';

        return "{$scheme}://{$host}{$port}{$path}{$query}{$fragment}";
    }
}
