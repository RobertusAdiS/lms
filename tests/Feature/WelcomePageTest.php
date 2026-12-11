<?php

namespace Tests\Feature;

use Tests\TestCase;

class WelcomePageTest extends TestCase
{
    public function test_welcome_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('app.name'));
    }
}
