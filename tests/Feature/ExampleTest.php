<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_first_page_leads_a_logged_out_visitor_to_login(): void
    {
        $this->get('/')->assertRedirect('/dashboard');

        $this->followingRedirects()->get('/')->assertOk()->assertSee('Welcome back');
    }
}
