<?php

namespace rocker\NgLaravel\Tests\Feature;

use rocker\NgLaravel\Exceptions\NgBuildServiceException;
use rocker\NgLaravel\Tests\TestCase;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;

class NgRouteTest extends TestCase
{
    private string $public;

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

    private function emit(string $file, string $content = ''): void
    {
        file_put_contents($this->public.'/assets/angular/'.$file, $content);
    }

    private function emitStats(string $file, array $outputs): void
    {
        $this->emit($file, json_encode(['inputs' => [], 'outputs' => array_fill_keys($outputs, ['bytes' => 1])]));
    }

    public static function statsFiles(): array
    {
        return [['stats.json'], ['browser-stats.json']];
    }

    #[DataProvider('statsFiles')]
    public function test_production_build(string $file): void
    {
        $this->emitStats($file, [
            'app-3WAKEEO2.css',
            'chunk-M7JJLE4X.js',
            'main-JIQJX5AE.js',
            'main-menu-N5JFGKUR.js',
            'polyfills-B6TNHZQ6.js',
            'styles-TAZMSP2Z.css',
            'theme.css',
        ]);

        $this->get('/some/page')
            ->assertOk()
            ->assertSeeInOrder([
                'href="/assets/angular/styles-TAZMSP2Z.css"',
                'src="/assets/angular/polyfills-B6TNHZQ6.js" type="module"',
                'src="/assets/angular/main-JIQJX5AE.js" type="module"',
            ], false)
            ->assertDontSee('theme.css')
            ->assertDontSee('app-3WAKEEO2.css')
            ->assertDontSee('main-menu');
    }

    public function test_production_build_without_polyfills_and_styles(): void
    {
        $this->emitStats('browser-stats.json', ['main-JIQJX5AE.js']);

        $this->get('/')
            ->assertOk()
            ->assertSee('main-JIQJX5AE.js')
            ->assertDontSee('polyfills')
            ->assertDontSee('rel="stylesheet"', false);
    }

    public function test_development_build_only_includes_emitted_files(): void
    {
        $this->emit('main.js');
        $this->emit('styles.css');

        $this->expectOutputString('');

        $this->get('/')
            ->assertOk()
            ->assertSee('/assets/angular/main.js')
            ->assertSee('/assets/angular/styles.css')
            ->assertDontSee('runtime.js')
            ->assertDontSee('vendor.js');
    }

    public static function brokenStats(): array
    {
        return [
            'no build' => [null],
            'invalid json' => ['{'],
            'no outputs' => ['{}'],
            'no main bundle' => ['{"outputs":{"styles.css":{}}}'],
        ];
    }

    #[DataProvider('brokenStats')]
    public function test_broken_build_does_not_leak_details(?string $stats): void
    {
        config(['app.debug' => false]);
        if ($stats !== null) {
            $this->emit('stats.json', $stats);
        }

        $this->expectOutputString('');

        $response = $this->get('/')
            ->assertStatus(500)
            ->assertDontSee('NgBuildService')
            ->assertDontSee('stats.json');
        $this->assertInstanceOf(NgBuildServiceException::class, $response->exception);
    }

    public function test_excepted_routes_are_not_forwarded(): void
    {
        $this->emit('main.js');

        $this->get('/api/unknown')->assertNotFound();
        $this->get('/assets/angular/chunk-OUTDATED.js')->assertNotFound();
        $this->get('/assets/other')->assertOk();
    }

    public function test_other_routes_take_precedence(): void
    {
        $this->emit('main.js');
        Route::get('/login', fn () => 'laravel login');

        $this->get('/login')->assertOk()->assertSee('laravel login');
        $this->get('/login/other')->assertOk()->assertSee('app-root');
    }

    public function test_only_get_requests_are_forwarded(): void
    {
        $this->emit('main.js');

        $this->post('/some/page')->assertStatus(405);
    }

    public function test_assets_are_cached_until_the_build_changes(): void
    {
        $this->emitStats('browser-stats.json', ['main-AAAAAAAA.js']);
        $this->get('/')->assertSee('main-AAAAAAAA.js');

        $key = 'nglaravel.'.md5(public_path('assets/angular').'/browser-stats.json');
        $cached = Cache::store('array')->get($key);
        $cached['assets']['main'] = 'main-FROMCACH.js';
        Cache::store('array')->forever($key, $cached);
        $this->get('/')->assertSee('main-FROMCACH.js');

        $this->emitStats('browser-stats.json', ['main-BBBBBBBB.js', 'chunk-CCCCCCCC.js']);
        $this->get('/')->assertSee('main-BBBBBBBB.js');
    }

    public function test_caching_can_be_disabled(): void
    {
        config(['angular.cache_store' => null]);
        $this->emitStats('browser-stats.json', ['main-AAAAAAAA.js']);

        $this->get('/')->assertSee('main-AAAAAAAA.js');
    }
}
