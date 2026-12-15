<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The application root redirects visitors to the login page.
     */
    public function test_the_application_redirects_root_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }
}
