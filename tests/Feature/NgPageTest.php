<?php

namespace rocker\NgLaravel\Tests\Feature;

use Illuminate\Support\Facades\Route;

class NgPageTest extends FeatureTestCase
{
    public function test_defaults(): void
    {
        config(['app.name' => 'My App']);
        $this->emit('main.js');

        $this->get('/')
            ->assertSee('<title>My App</title>', false)
            ->assertSee('<base href="/" />', false)
            ->assertSee('<app-root></app-root>', false)
            ->assertDontSee('ng-shared');
        $this->assertTrue(Route::has('index'));
    }

    public function test_title_and_root(): void
    {
        config(['angular.title' => 'A & B', 'angular.root' => 'my-root']);
        $this->emit('main.js');

        $this->get('/')
            ->assertSee('<title>A &amp; B</title>', false)
            ->assertSee('<my-root></my-root>', false)
            ->assertDontSee('app-root');
    }

    public function test_shared_values_can_not_break_out_of_the_tag(): void
    {
        $shared = ['apiUrl' => 'https://example.com/api', 'evil' => '</script><script>alert(1)</script><!-- & "\''];
        config(['angular.shared' => $shared]);
        $this->emit('main.js');

        $html = $this->get('/')->assertOk()->assertDontSee('alert(1)</script>', false)->getContent();

        $this->assertSame(1, preg_match('~<script type="application/json" id="ng-shared">(.*?)</script>~s', $html, $match));
        $this->assertSame($shared, json_decode($match[1], true));
    }
}
