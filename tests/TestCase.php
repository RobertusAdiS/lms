<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // The test suite does not need compiled Vite assets, so it can run
        // before `npm install && npm run build` on a fresh clone.
        $this->withoutVite();
    }
}
