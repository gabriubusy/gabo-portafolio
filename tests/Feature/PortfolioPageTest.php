<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    public function test_renders_the_home_page_with_every_section(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(config('portfolio.perfil.nombre'));
        $response->assertSee(config('portfolio.perfil.titulo'));

        foreach (['inicio', 'proyectos', 'experiencia', 'habilidades', 'ia', 'formacion', 'contacto'] as $seccion) {
            $response->assertSee('id="'.$seccion.'"', false);
        }
    }

    public function test_renders_every_project_in_the_config(): void
    {
        $response = $this->get('/');

        foreach (array_merge(config('portfolio.destacados'), config('portfolio.proyectos')) as $proyecto) {
            $response->assertSee($proyecto['nombre']);
        }
    }

    public function test_links_the_self_hosted_fonts_and_the_built_assets(): void
    {
        $response = $this->get('/');

        $response->assertSee('@font-face', false);
        $response->assertSee('Bricolage Grotesque', false);
        $response->assertSee('/build/assets/', false);
    }

    public function test_exposes_the_icons(): void
    {
        $response = $this->get('/');

        $response->assertSee('rel="icon"', false);
        $response->assertSee('rel="apple-touch-icon"', false);

        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
        $this->assertGreaterThan(0, filesize(public_path('apple-touch-icon.png')));
    }

    public function test_exposes_absolute_social_metadata(): void
    {
        $sitio = config('portfolio.sitio');

        $response = $this->get('/');

        $response->assertSee('<link rel="canonical" href="'.$sitio.'/">', false);
        $response->assertSee('<meta property="og:url" content="'.$sitio.'/">', false);
        $response->assertSee('<meta property="og:image" content="'.$sitio.'/images/og.jpg">', false);
        $response->assertSee('<meta property="og:type" content="website">', false);
        $response->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

        $this->assertFileExists(public_path('images/og.jpg'));
    }
}
