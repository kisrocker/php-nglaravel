<?php

namespace rocker\NgLaravel\Tests\Feature;

use rocker\NgLaravel\Tests\TestCase;
use Illuminate\Filesystem\Filesystem;

/**
 * Provides a temporary public folder to put Angular builds into.
 */
abstract class FeatureTestCase extends TestCase
{
    protected string $public;

    protected function setUp(): void
    {
        parent::setUp();

        // the working directory is not the public folder here, just as with Octane
        $this->public = sys_get_temp_dir().'/nglaravel-'.bin2hex(random_bytes(8));
        mkdir($this->public.'/assets/angular', 0777, true);
        $this->app->usePublicPath($this->public);
        config(['angular.cache_store' => 'array']);
        config(['app.key' => 'base64:'.base64_encode(str_repeat('a', 32))]);
    }

    protected function tearDown(): void
    {
        (new Filesystem)->deleteDirectory($this->public);

        parent::tearDown();
    }

    protected function emit(string $file, string $content = ''): void
    {
        file_put_contents($this->public.'/assets/angular/'.$file, $content);
    }

    protected function emitStats(string $file, array $outputs): void
    {
        $this->emit($file, json_encode(['inputs' => [], 'outputs' => array_fill_keys($outputs, ['bytes' => 1])]));
    }
}
