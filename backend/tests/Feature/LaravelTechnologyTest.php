<?php

namespace Tests\Feature;

use Tests\TestCase;

class LaravelTechnologyTest extends TestCase
{
    public function test_laravel_is_a_public_technology_page_with_complete_seo_content(): void
    {
        $response = $this->get('/technologie/laravel');
        $response->assertOk()
            ->assertSee('<title>Laravel w aplikacjach dla firm | GESOFT</title>', false)
            ->assertSee('rel="canonical" href="https://gesoft.pl/technologie/laravel"', false)
            ->assertSee('TechArticle', false)
            ->assertSee('https://laravel.com/docs/13.x/eloquent-relationships', false)
            ->assertSee('Jak dobieramy zakres aplikacji', false)
            ->assertSee('/technologie/laravel/queries.svg', false)
            ->assertDontSee('hreflang="en"', false);
        $this->get('/technologie/laravel?lang=en')->assertOk()
            ->assertSee('<html lang="pl">', false)
            ->assertSee('rel="canonical" href="https://gesoft.pl/technologie/laravel"', false);
        $this->get('/technologie')->assertOk()->assertSee('/technologie/laravel', false);
    }

    public function test_guide_has_over_twenty_thousand_characters_and_local_illustrations(): void
    {
        $guide = json_decode(file_get_contents(base_path('../frontend/src/data/laravel-guide.json')), true);
        $body = implode("\n", array_merge(...array_column($guide['sections'], 'paragraphs')));
        $this->assertGreaterThanOrEqual(20000, mb_strlen($body));
        $this->assertSame($guide['characterCount'], mb_strlen($body));
        $this->assertCount(2, $guide['photos']);
        $this->assertCount(3, $guide['visuals']);
        foreach (array_merge($guide['photos'], array_values($guide['visuals'])) as $image) {
            $this->assertFileExists(public_path(ltrim($image['src'], '/')));
            $this->assertNotEmpty($image['alt']);
        }
        $this->assertStringContainsString('Liczby', $guide['visuals']['queries']['caption']);
    }
}
