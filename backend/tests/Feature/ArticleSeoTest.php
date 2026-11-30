<?php

namespace Tests\Feature;

use Tests\TestCase;

class ArticleSeoTest extends TestCase
{

    public function test_static_pages_have_self_canonical_and_language_pair(): void
    {
        $pl = $this->get('/o-nas');
        $pl->assertOk();
        $pl->assertSee('rel="canonical" href="https://gesoft.pl/o-nas"', false);
        $pl->assertSee('hreflang="en" href="https://gesoft.pl/o-nas?lang=en"', false);
        $pl->assertSee('<title>O nas - GESOFT | Paweł Matusiak</title>', false);

        $en = $this->get('/o-nas?lang=en');
        $en->assertOk();
        $en->assertSee('rel="canonical" href="https://gesoft.pl/o-nas?lang=en"', false);
        $en->assertSee('property="og:url" content="https://gesoft.pl/o-nas?lang=en"', false);
        $en->assertSee('hreflang="pl" href="https://gesoft.pl/o-nas"', false);
        $en->assertSee('<title>About - GESOFT | Paweł Matusiak</title>', false);
        $en->assertSee('lang="en"', false);

        $homeEn = $this->get('/?lang=en');
        $homeEn->assertOk();
        $homeEn->assertSee('rel="canonical" href="https://gesoft.pl/?lang=en"', false);
    }
    public function test_inspirations_page_has_self_canonical(): void
    {
        $pl = $this->get('/portfolio');
        $pl->assertOk();
        $pl->assertSee('rel="canonical" href="https://gesoft.pl/portfolio"', false);
        $pl->assertSee('hreflang="en" href="https://gesoft.pl/portfolio?lang=en"', false);
        $pl->assertSee('<title>Inspiracje - GESOFT | Przykłady projektów</title>', false);

        $en = $this->get('/portfolio?lang=en');
        $en->assertOk();
        $en->assertSee('rel="canonical" href="https://gesoft.pl/portfolio?lang=en"', false);
        $en->assertSee('<title>Inspirations - GESOFT | Project Examples</title>', false);
    }
    public function test_homepage_noscript_has_sales_copy_not_javascript_stub(): void
    {
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Dedykowane aplikacje webowe i systemy dla firm', false);
        $home->assertSee('/uslugi/aplikacje-webowe', false);
        $home->assertSee('/uslugi/oprogramowanie-na-zamowienie', false);
        $home->assertDontSee('Ta strona wymaga włączonego JavaScript', false);

        $contact = $this->get('/kontakt');
        $contact->assertOk();
        $contact->assertSee('<h1>Kontakt z GESOFT</h1>', false);
        $contact->assertSee('biuro@gesoft.pl', false);
        $contact->assertDontSee('Ta strona wymaga włączonego JavaScript', false);
        $home->assertDontSee('/artykuly', false);
    }

    public function test_service_and_author_pages_stay_without_articles(): void
    {
        $pl = $this->get('/uslugi/aplikacje-webowe');
        $pl->assertOk();
        $pl->assertSee('<title>Aplikacje webowe na zamówienie dla firm | GESOFT</title>', false);
        $pl->assertSee('Dedykowane aplikacje webowe dla firm', false);
        $pl->assertSee('FAQPage', false);
        $pl->assertDontSee('/artykuly/', false);

        $author = $this->get('/autor/pawel-matusiak');
        $author->assertOk();
        $author->assertSee('<title>Paweł Matusiak — założyciel GESOFT</title>', false);
        $author->assertSee('ProfilePage', false);
        $author->assertDontSee('/artykuly/', false);
    }

    public function test_removed_article_urls_are_not_found(): void
    {
        $this->get('/artykuly')->assertNotFound();
        $this->get('/artykuly/ile-kosztuje-aplikacja-laravel')->assertNotFound();
        $this->get('/rss.xml')->assertNotFound();
        $this->get('/rss-en.xml')->assertNotFound();
    }

    public function test_sitemap_lists_service_and_author_pages(): void
    {
        $path = app(\App\Services\Content\SitemapWriter::class)->write();
        $xml = (string) file_get_contents($path);

        $this->assertStringContainsString('https://gesoft.pl/uslugi/aplikacje-webowe</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/uslugi/oprogramowanie-na-zamowienie</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/autor/pawel-matusiak</loc>', $xml);
        $this->assertStringNotContainsString('/artykuly', $xml);
        $this->assertStringNotContainsString('rss.xml', $xml);
    }
    public function test_polish_inspiracje_url_redirects_to_portfolio(): void
    {
        $this->get('/inspiracje')->assertRedirect('/portfolio');
        $this->get('/inspiracje?lang=en')->assertRedirect('/portfolio?lang=en');
        $this->get('/inspiracje/crm')->assertRedirect('/portfolio/crm');
    }
    public function test_inspiration_detail_has_unique_canonical_and_body(): void
    {
        $pl = $this->get('/portfolio/crm');
        $pl->assertOk();
        $pl->assertSee('<title>System CRM / zarządzanie klientami — inspiracja | GESOFT</title>', false);
        $pl->assertSee('rel="canonical" href="https://gesoft.pl/portfolio/crm"', false);
        $pl->assertSee('hreflang="en" href="https://gesoft.pl/portfolio/crm?lang=en"', false);
        $pl->assertSee('zarządzanie bazą klientów', false);
        $pl->assertSee('CreativeWork', false);
        $pl->assertSee('property="og:image" content="https://gesoft.pl/portfolio/crm.png"', false);

        $en = $this->get('/portfolio/crm?lang=en');
        $en->assertOk();
        $en->assertSee('<title>CRM / Customer Management System — inspiration | GESOFT</title>', false);
        $en->assertSee('rel="canonical" href="https://gesoft.pl/portfolio/crm?lang=en"', false);
        $en->assertSee('lang="en"', false);
    }
    public function test_unknown_inspiration_is_404(): void
    {
        $this->get('/portfolio/nie-ma-takiego')->assertNotFound();
        $this->get('/portfolio/nie-ma-takiego')->assertSee('noindex, nofollow', false);
    }
    public function test_portfolio_query_projekt_redirects_to_path(): void
    {
        $this->get('/portfolio?projekt=crm')->assertRedirect('/portfolio/crm')->assertStatus(301);
        $this->get('/portfolio?projekt=crm&lang=en')->assertRedirect('/portfolio/crm?lang=en')->assertStatus(301);
    }
    public function test_inspirations_listing_links_to_detail_pages(): void
    {
        $pl = $this->get('/portfolio');
        $pl->assertOk();
        $pl->assertSee('https://gesoft.pl/portfolio/crm', false);
        $pl->assertSee('CollectionPage', false);
        $pl->assertSee('System CRM / zarządzanie klientami', false);
    }
    public function test_sitemap_lists_inspiration_pages(): void
    {
        $path = app(\App\Services\Content\SitemapWriter::class)->write();
        $xml = (string) file_get_contents($path);

        $this->assertStringContainsString('https://gesoft.pl/portfolio/crm</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/portfolio/transport</loc>', $xml);
        $this->assertStringContainsString('href="https://gesoft.pl/portfolio/crm?lang=en"', $xml);
    }
    public function test_admin_is_noindex(): void
    {
        $response = $this->get('/admin');

        $response->assertOk();
        $response->assertSee('noindex, nofollow', false);
    }
}
