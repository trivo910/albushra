<?php

namespace Tests\Feature;

use Tests\TestCase;

class FaviconTest extends TestCase
{
    public function test_public_and_admin_pages_use_the_home_favicon(): void
    {
        $favicon = asset('storage/home/favicon.png');
        $this->assertFileExists(public_path('storage/home/favicon.png'));

        foreach (['/login', '/admin/login'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('<link rel="icon" type="image/png" href="'.$favicon.'">', false);
        }
    }
}
