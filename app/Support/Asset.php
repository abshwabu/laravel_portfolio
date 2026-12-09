<?php

namespace App\Support;

class Asset
{
    /**
     * In-memory cache for asset hashes during the request lifecycle.
     */
    protected static array $manifest = [];

    /**
     * Get content-hashed asset URL (e.g. css/main.a1b2c3d4.css).
     *
     * Ensures physical hashed file exists on disk for zero-overhead static serving.
     */
    public static function hashed(string $path): string
    {
        $cleanPath = ltrim(preg_replace('/\?.*$/', '', $path), '/');

        if (isset(static::$manifest[$cleanPath])) {
            return asset(static::$manifest[$cleanPath]);
        }

        $fullPath = public_path($cleanPath);

        if (! file_exists($fullPath)) {
            return asset($cleanPath);
        }

        $ext = pathinfo($cleanPath, PATHINFO_EXTENSION);
        $name = pathinfo($cleanPath, PATHINFO_FILENAME);
        $dir = pathinfo($cleanPath, PATHINFO_DIRNAME);
        $dirPrefix = ($dir === '.' || $dir === '') ? '' : $dir . '/';

        $content = file_get_contents($fullPath);
        if ($ext === 'css') {
            $content = static::minifyCss($content);
        } elseif ($ext === 'js') {
            $content = static::minifyJs($content, $fullPath);
        }

        $hash = substr(md5($content), 0, 8);
        $hashedRelativePath = "{$dirPrefix}{$name}.{$hash}.{$ext}";
        static::$manifest[$cleanPath] = $hashedRelativePath;

        // Ensure physical file exists on disk; fall back to query-string versioning if directory is read-only
        $hashedFullPath = public_path($hashedRelativePath);
        if (! file_exists($hashedFullPath)) {
            if (@file_put_contents($hashedFullPath, $content) === false) {
                return asset($cleanPath) . '?v=' . $hash;
            }
        }

        return asset($hashedRelativePath);
    }

    /**
     * Native CSS minification.
     */
    public static function minifyCss(string $css): string
    {
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
        $css = preg_replace('/\s*([{}|:;,>+~])\s*/', '$1', $css);
        $css = preg_replace('/;+/', ';', $css);
        $css = str_replace(';}', '}', $css);
        $css = preg_replace('/\s+/', ' ', $css);
        return trim($css);
    }

    /**
     * Deterministic native JavaScript minification (safe on all servers without Node/npx).
     */
    public static function minifyJs(string $js, ?string $filePath = null): string
    {
        $js = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $js);
        $lines = explode("\n", $js);
        $out = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '//')) {
                continue;
            }
            $out[] = $trimmed;
        }

        return implode("\n", $out);
    }
}
