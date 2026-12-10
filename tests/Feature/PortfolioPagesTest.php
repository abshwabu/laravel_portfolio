<?php

namespace Tests\Feature;

use App\Models\Project;
use Tests\TestCase;

class PortfolioPagesTest extends TestCase
{
    public function test_home_page_shows_featured_projects_or_falls_back_to_chronological_order(): void
    {
        $originalFeaturedIds = Project::where('is_featured', true)->pluck('id')->all();

        try {
            Project::query()->update(['is_featured' => false]);

            $nonFeatured = Project::create([
                'title' => 'Chronological Fallback Test Project',
                'image' => '',
                'keyword' => 'Laravel',
                'description' => 'Non-featured test project',
                'is_featured' => false,
            ]);

            $featured = Project::create([
                'title' => 'Featured Spotlight Test Project',
                'image' => '',
                'keyword' => 'Laravel',
                'description' => 'Featured test project',
                'is_featured' => false,
            ]);

            // With no featured projects, both appear in chronological fallback
            $this->get('/')
                ->assertOk()
                ->assertSee('Chronological Fallback Test Project')
                ->assertSee('Featured Spotlight Test Project');

            // Once one project is featured, only featured projects appear on Home
            $featured->update(['is_featured' => true]);

            $this->get('/')
                ->assertOk()
                ->assertSee('Featured Spotlight Test Project')
                ->assertDontSee('Chronological Fallback Test Project');

            $nonFeatured->delete();
            $featured->delete();
        } finally {
            Project::query()->update(['is_featured' => false]);
            if (! empty($originalFeaturedIds)) {
                Project::whereIn('id', $originalFeaturedIds)->update(['is_featured' => true]);
            }
        }
    }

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
