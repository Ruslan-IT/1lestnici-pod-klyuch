<?php

namespace App\Support;

class PerilaCatalog
{
    public static function products(): array
    {
        $products = config('perila.products', []);

        foreach ($products as $id => $product) {
            $products[$id]['price'] = self::formatPrice((string) ($product['price'] ?? ''));
        }

        return $products;
    }

    public static function formatPrice(string $price): string
    {
        $price = trim($price);
        if ($price === '') {
            return $price;
        }

        return (string) preg_replace('/\s*руб\.?\s*$/u', ' р. м/п', $price);
    }

    public static function product(int $id): ?array
    {
        $products = self::products();

        return $products[$id] ?? null;
    }

    public static function catalogImage(int $id): ?string
    {
        $dir = public_path('images/perila/catalog');
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $path = $dir . DIRECTORY_SEPARATOR . $id . '.' . $ext;
            if (is_file($path)) {
                return 'images/perila/catalog/' . $id . '.' . $ext;
            }
        }

        return null;
    }

    public static function productImages(int $id): array
    {
        $images = [];
        $seenHashes = [];

        $appendUnique = static function (string $relativePath) use (&$images, &$seenHashes): void {
            $absolute = public_path($relativePath);
            if (!is_file($absolute)) {
                return;
            }

            $hash = md5_file($absolute);
            if ($hash === false) {
                return;
            }

            // One visual photo once: catalog and detail/N.1 are often the same file.
            if (isset($seenHashes[$hash])) {
                return;
            }

            $seenHashes[$hash] = true;
            $images[] = $relativePath;
        };

        $main = self::catalogImage($id);
        if ($main) {
            $appendUnique($main);
        }

        $detailDir = public_path('images/perila/detail');
        if (!is_dir($detailDir)) {
            return $images;
        }

        $files = [];
        foreach (scandir($detailDir) ?: [] as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            if (!preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) {
                continue;
            }

            $base = pathinfo($file, PATHINFO_FILENAME);
            if (!preg_match('/^' . preg_quote((string) $id, '/') . '\.(\d+)$/', $base, $m)) {
                continue;
            }

            // Skip .0 copies of the main catalog photo kept only as import leftovers.
            if ((int) $m[1] === 0) {
                continue;
            }

            $files[(int) $m[1]] = 'images/perila/detail/' . $file;
        }

        ksort($files, SORT_NUMERIC);

        foreach ($files as $path) {
            $appendUnique($path);
        }

        return $images;
    }

    public static function optimized(string $relative, string $variant = 'large'): string
    {
        $relative = ltrim(str_replace('\\', '/', $relative), '/');
        if ($relative === '' || !str_starts_with($relative, 'images/perila/') || str_contains($relative, '/opt/')) {
            return $relative;
        }

        if (!in_array($variant, ['card', 'thumb', 'large'], true)) {
            $variant = 'large';
        }

        $webp = preg_replace('#^images/perila/#', 'images/perila/opt/' . $variant . '/', $relative);
        $webp = preg_replace('/\.[^.]+$/', '.webp', (string) $webp);

        $originalPath = public_path($relative);
        $optimizedPath = public_path($webp);
        if (!is_file($optimizedPath)) {
            return $relative;
        }

        if (is_file($originalPath) && filesize($optimizedPath) >= filesize($originalPath)) {
            return $relative;
        }

        return $webp;
    }

    public static function rutubeId(string $url): ?string
    {
        if (!preg_match('#rutube\.ru/(?:video(?:/private)?|play/embed)/([a-f0-9]+)#i', trim($url), $match)) {
            return null;
        }

        return strtolower($match[1]);
    }

    public static function rutubePoster(string $url): ?string
    {
        $id = self::rutubeId($url);
        if (!$id) {
            return null;
        }

        $relative = 'images/perila/video/' . $id . '.webp';

        return is_file(public_path($relative)) ? $relative : null;
    }

    public static function rutubeEmbed(string $url): ?string
    {
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        if (!preg_match('#rutube\.ru/(?:video(?:/private)?|play/embed)/([a-f0-9]+)#i', $url, $match)) {
            return null;
        }

        $query = [];
        $parts = parse_url($url);
        if (!empty($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        $embed = 'https://rutube.ru/play/embed/' . $match[1] . '/';
        if (!empty($query['p'])) {
            $embed .= '?p=' . rawurlencode($query['p']);
        }

        return $embed;
    }
}
