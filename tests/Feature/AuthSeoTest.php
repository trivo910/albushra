<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthSeoTest extends TestCase
{
    public function test_auth_pages_have_distinct_meta_descriptions(): void
    {
        $pages = [
            '/login' => 'Sign in to your Al Bushra account to manage your Hajj and Umrah bookings and travel services.',
            '/forgot-password' => 'Request a secure password reset link for your Al Bushra account.',
            '/register' => 'Create an Al Bushra account to manage bookings and access Hajj and Umrah travel services.',
            '/reset-password/test-token' => 'Choose a new password to restore access to your Al Bushra account.',
        ];

        foreach ($pages as $path => $description) {
            $this->get($path)
                ->assertOk()
                ->assertSee('<meta name="description" content="'.$description.'">', false);
        }
    }
}
