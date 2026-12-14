<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * The tests render the views without the compiled Vite assets,
     * so that they do not require "npm run build".
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }
}
