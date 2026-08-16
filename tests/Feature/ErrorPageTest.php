<?php

namespace Tests\Feature;

use Tests\TestCase;

class ErrorPageTest extends TestCase
{
    public function test_missing_url_renders_custom_404_page(): void
    {
        $response = $this->get('/ruta-que-no-existe');

        $response->assertStatus(404);
        $response->assertSee('404');
        $response->assertSee('La página que buscas no existe');
        $response->assertSee('Volver al inicio');
        $response->assertSee('Ir al blog');
    }

    public function test_missing_blog_post_renders_custom_404_page(): void
    {
        $response = $this->get('/blog/post-que-no-existe');

        $response->assertStatus(404);
        $response->assertSee('Página no encontrada');
        $response->assertDontSee('class="news-card"');
    }

    public function test_every_error_view_renders_its_code_and_actions(): void
    {
        foreach ([403, 404, 419, 429, 500, 503] as $code) {
            $html = view("errors.{$code}")->render();

            $this->assertStringContainsString((string) $code, $html, "La vista errors.{$code} debe mostrar su código.");
            $this->assertStringContainsString('Volver al inicio', $html, "La vista errors.{$code} debe incluir el botón de inicio.");
            $this->assertStringContainsString('Ir al blog', $html, "La vista errors.{$code} debe incluir el botón del blog.");
        }
    }
}
