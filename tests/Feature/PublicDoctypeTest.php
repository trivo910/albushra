<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicDoctypeTest extends TestCase
{
    public function test_reported_public_pages_start_with_the_html5_doctype(): void
    {
        $paths = [
            '/',
            '/umrah?page=2',
            '/packages?page=3',
            '/blog?page=5',
            '/hajj-packages-from-bangalore-2027',
            '/hajj',
            '/gallery',
            '/faqs',
            '/contact',
            '/about-us',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $this->assertStringStartsWith('<!DOCTYPE html>', $response->getContent(), $path);
        }
    }
}
