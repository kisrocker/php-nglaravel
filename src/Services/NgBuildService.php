<?php

namespace rocker\NgLaravel\Services;

use rocker\NgLaravel\Exceptions\NgBuildServiceException;
use Illuminate\Support\Facades\Cache;
use JsonException;

/**
 * Service to handle angular assets.
 */
class NgBuildService
{
    /**
     * The stats files Angular may write, in order of preference.
     *
     * Newer Angular versions write browser-stats.json, older ones stats.json.
     */
    private const STATS_FILES = ['browser-stats.json', 'stats.json'];

    /**
     * The hash Angular appends to the file names of a production build.
     */
    private const HASH = '[.-](?:[A-Z0-9]{8}|[a-f0-9]{16,20})';

    /**
     * The cached assets.
     *
     * We'll cache our asset names here, so we don't have to
     * extract them from the stats file more than once.
     */
    private ?array $assets = null;

    /**
     * Get the assets of the production build.
     *
     * The array is empty for a development build, which has no stats file.
     * Otherwise it always contains `main`. `styles` and `polyfills` are only
     * set if Angular emitted them, e.g. zoneless apps have no polyfills.
     * All remaining scripts are listed in `chunks`.
     *
     * @throws \rocker\NgLaravel\Exceptions\NgBuildServiceException
     */
    public function assets(): array
    {
        return $this->assets ??= $this->extract();
    }

    /**
     * Extract the assets from the stats file.
     */
    private function extract(): array
    {
        $directory = public_path(config('angular.output'));

        foreach (self::STATS_FILES as $file) {
            if (is_file("$directory/$file")) {
                return $this->remember("$directory/$file");
            }
        }

        if (is_file("$directory/main.js")) {
            return [];
        }

        throw new NgBuildServiceException;
    }

    /**
     * Get the assets from the cache, as long as the stats file is unchanged.
     *
     * The stats file can be several megabytes large, so we don't want to parse
     * it on every request.
     */
    private function remember(string $path): array
    {
        $store = config('angular.cache_store');
        if (!$store) {
            return $this->parse($path);
        }

        clearstatcache(true, $path);
        $version = filemtime($path).'-'.filesize($path);
        $key = 'nglaravel.'.md5($path);

        $cached = Cache::store($store)->get($key);
        if (is_array($cached) && ($cached['version'] ?? null) === $version) {
            return $cached['assets'];
        }

        $assets = $this->parse($path);
        Cache::store($store)->forever($key, ['version' => $version, 'assets' => $assets]);

        return $assets;
    }

    /**
     * Parse the given stats file.
     */
    private function parse(string $path): array
    {
        try {
            $stats = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new NgBuildServiceException("The Angular stats file [$path] is not valid JSON.", 0, $e);
        }

        if (!isset($stats['outputs']) || !is_array($stats['outputs'])) {
            throw new NgBuildServiceException("The Angular stats file [$path] has no 'outputs'.");
        }

        $assets = [];
        foreach (array_keys($stats['outputs']) as $output) {
            if ($this->isBundle($output, 'main', 'js')) {
                $assets['main'] = $output;
            } elseif ($this->isBundle($output, 'polyfills', 'js')) {
                $assets['polyfills'] = $output;
            } elseif ($this->isBundle($output, 'styles', 'css')) {
                $assets['styles'] = $output;
            } elseif (str_ends_with($output, '.js')) {
                $assets['chunks'][] = $output;
            }
        }

        if (!isset($assets['main'])) {
            throw new NgBuildServiceException("The Angular stats file [$path] contains no main bundle.");
        }

        return $assets;
    }

    /**
     * Whether the file is the given bundle, with or without a hash.
     *
     * Lazy chunks and components may share the prefix (e.g. main-menu-ABCD1234.js).
     */
    private function isBundle(string $file, string $name, string $extension): bool
    {
        return preg_match('/^'.$name.'(?:'.self::HASH.')?\.'.$extension.'$/D', $file) === 1;
    }
}
