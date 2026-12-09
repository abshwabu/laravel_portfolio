<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioPagesTest extends TestCase
{
    public function test_all_portfolio_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('cmd-palette', false)
            ->assertSee('local-clock', false)
            ->assertSee('spotlight-card', false)
            ->assertSee('Selected Work');

        $this->get('/about')
            ->assertOk()
            ->assertSee('Background')
            ->assertSee('Experience')
            ->assertSee('Tech Stack');

        $this->get('/projects')
            ->assertOk()
            ->assertSee('project-filter', false)
            ->assertSee('project-modal', false);

        $this->get('/certificates')
            ->assertOk()
            ->assertSee('Certificates');

        $this->get('/photos')
            ->assertOk()
            ->assertSee('Certificates');
    }
}
