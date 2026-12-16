<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_the_home_page_is_the_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('public.landing')
            ->assertSee('<link rel="canonical" href="'.url('/').'">', false);
    }

    public function test_the_old_preview_address_redirects_home(): void
    {
        $this->get('/landing')->assertStatus(301)->assertRedirect('/');
    }
}
