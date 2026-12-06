<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioTest extends TestCase
{
    public function test_home_renders_the_redesigned_english_portfolio(): void
    {
        $response = $this->get('/');

        $response->assertSee('<html lang="en">', false)
            ->assertSee('Full Stack Developer')
            ->assertSee('Full Stack developer focused on building practical web applications')
            ->assertSee('Technical Skills')
            ->assertSee('Full Stack Development')
            ->assertSee('Continuous Learning')
            ->assertSee('Projects')
            ->assertSee('More about this project')
            ->assertSee('Contact Me')
            ->assertSee('mailto:sinisa.glavas.dev@gmail.com', false)
            ->assertSee('https://www.youtube-nocookie.com/embed/cPpthwlqtc4', false)
            ->assertSee('https://www.youtube-nocookie.com/embed/BNDkT6ah3_w', false)
            ->assertSee('https://www.youtube.com/watch?v=cPpthwlqtc4', false)
            ->assertSee('https://www.youtube.com/watch?v=BNDkT6ah3_w', false)
            ->assertSee('View Projects')
            ->assertSee('images/tech/laravel.svg', false)
            ->assertSee('images/tech/docker.svg', false)
            ->assertDontSee('Software and Web Developer')
            ->assertDontSee('four years of experience')
            ->assertDontSee('optical care and retail')
            ->assertDontSee('code-river', false)
            ->assertDontSee('Live Demo')
            ->assertDontSee('Watch Demo');
    }

    public function test_serbian_portfolio_is_not_available(): void
    {
        $this->get('/sr')->assertNotFound();
    }

    public function test_english_url_renders_project_and_navigation_destinations(): void
    {
        $response = $this->get('/en');

        $response->assertSee('href="#projects"', false)
            ->assertSee('href="#contact"', false)
            ->assertSee('/cv', false)
            ->assertSee('https://github.com/sinisaglavas/eCommerce', false)
            ->assertDontSee('href="#skills"', false);
    }

    public function test_cv_page_renders_a_printable_html_cv(): void
    {
        $this->get('/cv')
            ->assertSee('Siniša Glavaš')
            ->assertSee('Full Stack Developer')
            ->assertSee('Contact')
            ->assertSee('Technologies')
            ->assertSee('Work Experience')
            ->assertSee('CURRICULUM VITAE / PROJECTS')
            ->assertSee('Projects')
            ->assertSee('Voltio')
            ->assertSee('Technical Implementation')
            ->assertSee('Scheduled order handling (v1.0)')
            ->assertSee('Access management')
            ->assertSee('https://www.youtube.com/@sinisha_g', false)
            ->assertSee('github.com/sinisaglavas/eCommerce')
            ->assertSee('cv-sheet--a4', false)
            ->assertSee('cv-timeline', false)
            ->assertSee('Print / Save as PDF')
            ->assertSee('data-print-cv', false)
            ->assertSee('/en#home', false)
            ->assertSee('← Back')
            ->assertDontSee('Core Strengths')
            ->assertDontSee('Tomislav Nikolić')
            ->assertDontSee('<object', false);
    }

    public function test_cv_preview_is_displayed_inline(): void
    {
        $this->get('/cv/pdf')->assertOk()->assertHeader('content-disposition', 'inline; filename="Sinisa-Glavas-CV.pdf"');
    }

    public function test_cv_route_downloads_the_pdf(): void
    {
        $this->get('/cv/download')->assertOk()->assertDownload('Sinisa-Glavas-CV.pdf');
    }

    public function test_unsupported_languages_return_not_found(): void
    {
        $this->get('/sr')->assertNotFound();
        $this->get('/de')->assertNotFound();
        $this->get('/cv?lang=sr')->assertNotFound();
    }
}
