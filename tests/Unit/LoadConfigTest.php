<?php

namespace rocker\NgLaravel\Tests\Unit;

use rocker\NgLaravel\Tests\TestCase;

class LoadConfigTest extends TestCase
{
    public function test_load_config(): void
    {
        $this->assertSame('assets/angular', config('angular.output'));
        $this->assertSame(['web'], config('angular.middleware'));
    }
}
