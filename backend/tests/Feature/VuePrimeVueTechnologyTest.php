<?php

namespace Tests\Feature;

use App\Services\Content\SitemapWriter;
use Tests\TestCase;

class VuePrimeVueTechnologyTest extends TestCase
{
    public function test_vue_and_primevue_are_published_in_technologies(): void
    {
        $this->get('/technologie/vue-primevue')->assertOk()
            ->assertSee('<title>Vue.js i PrimeVue w aplikacjach dla firm | GESOFT</title>', false)
            ->assertSee('rel="canonical" href="https://gesoft.pl/technologie/vue-primevue"', false)
            ->assertSee('TechArticle', false)
            ->assertSee('Vue i React', false)
            ->assertSee('Jak porównujemy Vue z Angularem', false)
            ->assertSee('Vue i Svelte', false)
            ->assertSee('Dlaczego warto rozważyć PrimeVue', false)
            ->assertSee('https://primevue.dev/datatable/', false)
            ->assertSee('/technologie/vue-primevue/virtualization.svg', false)
            ->assertDontSee('hreflang="en"', false);
        $this->get('/technologie/vue-primevue?lang=en')->assertOk()
            ->assertSee('<html lang="pl">', false)
            ->assertSee('rel="canonical" href="https://gesoft.pl/technologie/vue-primevue"', false);
        $this->get('/technologie')->assertOk()->assertSee('/technologie/vue-primevue', false);
        $xml = file_get_contents(app(SitemapWriter::class)->write());
        $this->assertStringContainsString('https://gesoft.pl/technologie/vue-primevue</loc>', $xml);
        $this->assertStringNotContainsString('https://gesoft.pl/technologie/vue-primevue?lang=en', $xml);
    }

    public function test_the_guide_has_substantial_text_direct_headings_and_local_figures(): void
    {
        $guide = json_decode(file_get_contents(base_path('../frontend/src/data/vue-primevue-guide.json')), true);
        $body = implode("\n", array_merge(...array_column($guide['sections'], 'paragraphs')));
        $this->assertGreaterThanOrEqual(20000, mb_strlen($body));
        $this->assertSame($guide['characterCount'], mb_strlen($body));
        foreach (array_merge([$guide['title']], array_column($guide['sections'], 'title'), array_column($guide['visuals'], 'title')) as $title) {
            $this->assertStringNotContainsString(':', $title);
            $this->assertDoesNotMatchRegularExpression('/(?:,? a nie |— nie |czym.*nie jest)/iu', $title);
        }
        $this->assertCount(2, $guide['photos']);
        $this->assertCount(3, $guide['visuals']);
        foreach (array_merge($guide['photos'], array_values($guide['visuals'])) as $image) {
            $this->assertFileExists(public_path(ltrim($image['src'], '/')));
            $this->assertNotEmpty($image['alt']);
        }
        $this->assertCount(4, array_filter($guide['sections'], fn ($section) => isset($section['code'])));
    }
}
