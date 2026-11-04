<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_displays_serbian_portfolio_and_language_switch(): void
    {
        $response = $this->get('/');

        $response->assertSee('<html lang="sr">', false)
            ->assertSee('Od stvarnog problema')
            ->assertSee('Pogledaj CV')
            ->assertSee('Optika Glavaš')
            ->assertSee('Sin Kolor')
            ->assertSee('Shopping Cart')
            ->assertSee('/en" lang="en"', false)
            ->assertDontSee('portfolio.hero_title');
    }

    public function test_explicit_serbian_url_displays_localized_experience(): void
    {
        $response = $this->get('/sr');

        $response->assertSee('Mentorski vođena backend praksa')
            ->assertSee('Zasebna mentorski vođena praksa')
            ->assertSee('Kompletan kod je privatan.');
    }

    public function test_english_url_translates_navigation_projects_and_experience(): void
    {
        $response = $this->get('/en');

        $response->assertSee('<html lang="en">', false)
            ->assertSee('Real-world problems.')
            ->assertSee('Explore my work')
            ->assertSee('View CV')
            ->assertSee('The full source code is private.')
            ->assertSee('Mentored backend internship')
            ->assertSee('/sr" lang="sr"', false)
            ->assertDontSee('Pogledaj projekte');
    }

    public function test_cv_page_shows_embedded_document_and_download_link(): void
    {
        $this->get('/cv')->assertSee('Pregled CV-a')
            ->assertSee('Preuzmi CV (PDF)')
            ->assertSee('/cv/pdf', false)
            ->assertSee('/cv/download', false);
    }

    public function test_cv_page_supports_english(): void
    {
        $this->get('/cv?lang=en')->assertSee('CV preview')
            ->assertSee('Download CV (PDF)')
            ->assertSee('Back to portfolio');
    }

    public function test_pdf_preview_is_displayed_inline(): void
    {
        $this->get('/cv/pdf')->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename="Sinisa-Glavas-CV.pdf"');
    }

    public function test_cv_rejects_unsupported_language(): void
    {
        $this->get('/cv?lang=de')->assertNotFound();
    }

    public function test_cv_route_downloads_the_pdf(): void
    {
        $this->get('/cv/download')
            ->assertOk()
            ->assertDownload('Sinisa-Glavas-CV.pdf')
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_unsupported_language_returns_not_found(): void
    {
        $this->get('/de')->assertNotFound();
    }
}
