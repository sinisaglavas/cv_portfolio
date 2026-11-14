<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_displays_english_portfolio_without_header_or_language_switch(): void
    {
        $response = $this->get('/');

        $response->assertSee('<html lang="en">', false)
            ->assertSee('Voltio')
            ->assertDontSee('Sin Kolor')
            ->assertDontSee('Shopping Cart')
            ->assertDontSee('https://github.com/sinisaglavas/oko-glavas', false)
            ->assertDontSee('<header', false)
            ->assertDontSee('hreflang=', false)
            ->assertDontSee('portfolio.hero_title')
            ->assertDontSee('class="hero container"', false)
            ->assertDontSee('id="about"', false)
            ->assertDontSee('href="#about"', false);
    }

    public function test_serbian_portfolio_is_not_available(): void
    {
        $this->get('/sr')->assertNotFound();
    }

    public function test_english_url_displays_project(): void
    {
        $response = $this->get('/en');

        $response->assertSee('<html lang="en">', false)
            ->assertSee('Voltio')
            ->assertSee('An online store in development')
            ->assertDontSee('id="experience"', false)
            ->assertDontSee('id="contact"', false)
            ->assertDontSee('href="#experience"', false)
            ->assertDontSee('href="#contact"', false)
            ->assertDontSee('<header', false)
            ->assertDontSee('hreflang=', false)
            ->assertDontSee('Pogledaj projekte');
    }

    public function test_cv_page_shows_embedded_document_and_download_link(): void
    {
        $this->get('/cv')->assertSee('CV preview')
            ->assertSee('Download CV (PDF)')
            ->assertSee('/cv/pdf', false)
            ->assertSee('/cv/download', false);
    }

    public function test_cv_page_rejects_serbian(): void
    {
        $this->get('/cv?lang=sr')->assertNotFound();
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
