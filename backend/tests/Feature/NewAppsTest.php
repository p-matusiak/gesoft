<?php

namespace Tests\Feature;

use App\Services\Content\SitemapWriter;
use Tests\TestCase;

class NewAppsTest extends TestCase
{
    public static function apps(): array
    {
        return [
            'BikeGo' => ['bikego', 'BikeGo – licznik rowerowy GPS na Androida | GESOFT', 'pl.gesoft.bikego', 'https://bikego.gesoft.pl/privacy', 'https://bikego.gesoft.pl/terms'],
            'Grupa Południe' => ['grupa-poludnie', 'Grupa Południe – wydarzenia i wyjazdy w aplikacji | GESOFT', 'pl.gesoft.grupapoludnie', 'https://grupa-poludnie.com/polityka-prywatnosci', 'https://grupa-poludnie.com/regulamin'],
        ];
    }

    /** @dataProvider apps */
    public function test_app_page_is_public_with_store_and_external_documents(string $slug, string $title, string $package, string $privacy, string $terms): void
    {
        $page = $this->get('/aplikacje/'.$slug);

        $page->assertOk();
        $page->assertSee('<title>'.$title.'</title>', false);
        $page->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/'.$slug.'"', false);
        $page->assertSee('https://play.google.com/store/apps/details?id='.$package, false);
        $page->assertSee('href="'.$privacy.'"', false);
        $page->assertSee('href="'.$terms.'"', false);
        $page->assertDontSee('https://gesoft.pl/aplikacje/'.$slug.'/polityka-prywatnosci', false);
    }

    /** @dataProvider apps */
    public function test_no_empty_local_legal_pages(string $slug): void
    {
        $this->get('/aplikacje/'.$slug.'/polityka-prywatnosci')->assertNotFound();
        $this->get('/aplikacje/'.$slug.'/regulamin')->assertNotFound();
    }

    /** @dataProvider apps */
    public function test_store_assets_are_in_the_frontend(string $slug): void
    {
        $app = json_decode(file_get_contents(base_path('../frontend/src/data/apps.json')), true)[$slug];
        $public = base_path('../frontend/public');

        $this->assertFileExists($public.$app['icon']);
        $this->assertCount(4, $app['screenshots']);
        foreach ($app['screenshots'] as $shot) {
            $this->assertFileExists($public.$shot['src']);
            $thumb = '/aplikacje/thumbs/'.$slug.'-'.basename($shot['src'], '.png').'.webp';
            $this->assertFileExists($public.$thumb);
        }
        $this->assertFileExists($public.'/img/google-play-badge-pl.png');
    }

    public function test_listing_and_sitemap_include_all_five_apps(): void
    {
        $list = $this->get('/aplikacje');
        $list->assertOk();
        foreach (['PinTrail', 'Warun PG', 'Work Time Tracker', 'BikeGo', 'Grupa Południe'] as $name) {
            $list->assertSee($name, false);
        }

        $xml = file_get_contents(app(SitemapWriter::class)->write());
        $this->assertStringContainsString('<loc>https://gesoft.pl/aplikacje/bikego</loc>', $xml);
        $this->assertStringContainsString('<loc>https://gesoft.pl/aplikacje/grupa-poludnie</loc>', $xml);
        $this->assertStringNotContainsString('aplikacje/bikego/polityka-prywatnosci', $xml);
        $this->assertStringContainsString('<loc>https://gesoft.pl/aplikacje/pintrail/polityka-prywatnosci</loc>', $xml);
    }
}
