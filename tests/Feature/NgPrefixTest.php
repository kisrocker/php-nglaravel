<?php

namespace rocker\NgLaravel\Tests\Feature;

use Illuminate\Support\Facades\Route;

class NgPrefixTest extends FeatureTestCase
{
    protected function getEnvironmentSetUp($app)
    {
        // the route is registered on boot, so this has to be set beforehand
        $app['config']->set('angular.prefix', '/admin/');
        $app['config']->set('angular.domain', 'app.example.com');
        $app['config']->set('angular.route_name', 'angular');
    }

    public function test_only_the_prefix_is_forwarded(): void
    {
        $this->emit('main.js');

        foreach (['/admin', '/admin/some/page'] as $uri) {
            $this->get("http://app.example.com$uri")
                ->assertOk()
                ->assertSee('<base href="/admin/" />', false)
                ->assertSee('src="/assets/angular/main.js"', false);
        }

        $this->get('http://app.example.com/')->assertNotFound();
        $this->get('http://app.example.com/administrator')->assertNotFound();
        $this->get('http://app.example.com/admin/api/unknown')->assertNotFound();
    }

    public function test_other_domains_are_not_forwarded(): void
    {
        $this->emit('main.js');

        $this->get('http://example.com/admin')->assertNotFound();
    }

    public function test_route_name(): void
    {
        $this->assertTrue(Route::has('angular'));
        $this->assertFalse(Route::has('index'));
        $this->assertSame('http://app.example.com/admin', route('angular'));
    }
}
