<?php

namespace Tests\Feature;

use App\Services\Content\SitemapWriter;
use Tests\TestCase;

class VpnClientAppTest extends TestCase
{
    private const BASE = 'https://gesoft.pl/aplikacje/vpn-client';

    public function test_app_page_links_to_local_privacy_policy_and_terms(): void
    {
        $page = $this->get('/aplikacje/vpn-client');

        $page->assertOk();
        $page->assertSee('<title>L2TP/IPsec VPN – klient VPN na Androida | GESOFT</title>', false);
        $page->assertSee('rel="canonical" href="'.self::BASE.'"', false);
        $page->assertSee('/aplikacje/vpn-client/polityka-prywatnosci', false);
        $page->assertSee('/aplikacje/vpn-client/regulamin', false);
    }

    public function test_privacy_policy_is_public_and_complete(): void
    {
        $page = $this->get('/aplikacje/vpn-client/polityka-prywatnosci');

        $page->assertOk();
        $page->assertSee('rel="canonical" href="'.self::BASE.'/polityka-prywatnosci"', false);
        $page->assertSee('Polityka prywatności L2TP/IPsec VPN', false);
        $page->assertSee('NIP 9372553467', false);
        $page->assertSee('devgesoft@gmail.com', false);
        $page->assertSee('nie zbiera, nie przesyła i nie udostępnia', false);
        $page->assertSee('Prezesa Urzędu Ochrony Danych Osobowych', false);
    }

    public function test_terms_are_public_and_complete(): void
    {
        $page = $this->get('/aplikacje/vpn-client/regulamin');

        $page->assertOk();
        $page->assertSee('rel="canonical" href="'.self::BASE.'/regulamin"', false);
        $page->assertSee('Regulamin L2TP/IPsec VPN', false);
        $page->assertSee('NIP 9372553467', false);
        $page->assertSee('nie jest usługą VPN', false);
        $page->assertSee('Zgłoszenia i reklamacje', false);
    }

    public function test_store_assets_exist(): void
    {
        $app = json_decode(file_get_contents(base_path('../frontend/src/data/apps.json')), true)['vpn-client'];
        $public = base_path('../frontend/public');

        $this->assertFileExists($public.$app['icon']);
        $this->assertFileExists($public.$app['ogImage']);
        $this->assertCount(5, $app['screenshots']);
        foreach ($app['screenshots'] as $shot) {
            $this->assertFileExists($public.$shot['src']);
            $this->assertFileExists($public.'/aplikacje/thumbs/vpn-client-'.basename($shot['src'], '.png').'.webp');
        }
    }

    public function test_listing_and_sitemap_include_the_app_and_its_documents(): void
    {
        $this->get('/aplikacje')->assertOk()->assertSee('L2TP/IPsec VPN', false);

        $xml = file_get_contents(app(SitemapWriter::class)->write());
        $this->assertStringContainsString('<loc>'.self::BASE.'</loc>', $xml);
        $this->assertStringContainsString('<loc>'.self::BASE.'/polityka-prywatnosci</loc>', $xml);
        $this->assertStringContainsString('<loc>'.self::BASE.'/regulamin</loc>', $xml);
    }
}
