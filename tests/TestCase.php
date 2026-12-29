<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Blade layouts call @vite(); skip the manifest lookup so the suite
        // doesn't depend on a built frontend.
        $this->withoutVite();
    }
}
