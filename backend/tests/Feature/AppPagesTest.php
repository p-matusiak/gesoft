<?php

namespace Tests\Feature;

use App\Services\Content\SitemapWriter;
use Tests\TestCase;

class AppPagesTest extends TestCase
{
    public function test_app_list_and_pintrail_pages_are_public(): void
    {
        $list = $this->get('/aplikacje');
        $list->assertOk();
        $list->assertSee('<title>Nasze oprogramowanie | GESOFT</title>', false);
        $list->assertSee('PinTrail', false);
        $list->assertSee('https://gesoft.pl/aplikacje/pintrail', false);
        $list->assertSee('Zobacz aplikację', false);
        $list->assertDontSee('Brak pliku:', false);
        $list->assertSee('https://play.google.com/store/apps/details?id=pl.gesoft.pintrail', false);

        $app = $this->get('/aplikacje/pintrail');
        $app->assertOk();
        $app->assertSee('<title>PinTrail – oficjalna strona | GESOFT</title>', false);
        $app->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/pintrail"', false);
        $app->assertSee('property="og:description" content="Pamiętaj, gdzie byłeś. Odkrywaj kolejne miejsca. Dziennik podróży zapisany na Twoim telefonie."', false);
        $app->assertSee('property="og:image" content="https://gesoft.pl/aplikacje/pintrail/og.png"', false);
        $app->assertSee('property="og:image:width" content="1024"', false);
        $app->assertSee('mailto:kontakt@gesoft.pl', false);
        $app->assertSee('/aplikacje/pintrail/polityka-prywatnosci', false);
        $app->assertSee('/aplikacje/pintrail/regulamin', false);
        $app->assertSee('/aplikacje/pintrail/google-play/screen-01.png', false);
        $app->assertDontSee('Brak pliku:', false);
        $app->assertDontSee('usun-konto', false);
        $app->assertDontSee('store-assets', false);
    }

    public function test_privacy_and_terms_are_public_without_account_deletion_page(): void
    {
        $privacy = $this->get('/aplikacje/pintrail/polityka-prywatnosci');
        $privacy->assertOk();
        $privacy->assertSee('<title>Polityka prywatności PinTrail | GESOFT</title>', false);
        $privacy->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/pintrail/polityka-prywatnosci"', false);
        $privacy->assertSee('PinTrail nie ma konta użytkownika', false);
        $privacy->assertSee('https://policies.google.com/privacy', false);
        $privacy->assertSee('https://uodo.gov.pl', false);
        $privacy->assertSee('mailto:kontakt@gesoft.pl', false);

        $terms = $this->get('/aplikacje/pintrail/regulamin');
        $terms->assertOk();
        $terms->assertSee('<title>Regulamin PinTrail | GESOFT</title>', false);
        $terms->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/pintrail/regulamin"', false);
        $terms->assertSee('Nie ma konta do usunięcia', false);
        $terms->assertSee('https://gesoft.pl/aplikacje/pintrail/polityka-prywatnosci', false);

        $this->get('/aplikacje/pintrail/usun-konto')->assertNotFound();
    }

    public function test_warunpg_and_legal_documents_are_public(): void
    {
        $this->get('/aplikacje')->assertOk()->assertSee('Nasze oprogramowanie')->assertSee('Warun PG');
        $this->get('/aplikacje/warunpg')->assertOk()
            ->assertSee('https://warunpg.gesoft.pl', false)
            ->assertSee('https://play.google.com/store/apps/details?id=pl.gesoft.warunpg', false)
            ->assertSee('SportsApplication', false)
            ->assertSee('/aplikacje/warunpg/polityka-prywatnosci', false)
            ->assertSee('/aplikacje/warunpg/regulamin', false)
            ->assertDontSee('Brak pliku:', false);
        foreach (['polityka-prywatnosci' => 'Polityka prywatności Warun PG', 'regulamin' => 'Regulamin Warun PG'] as $slug => $title) {
            $this->get('/aplikacje/warunpg/'.$slug)->assertOk()
                ->assertSee('<title>'.$title.' | GESOFT</title>', false)
                ->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/warunpg/'.$slug.'"', false)
                ->assertSee('mailto:kontakt@gesoft.pl', false);
        }
    }

    public function test_work_time_tracker_legal_documents_are_public(): void
    {
        $this->get('/aplikacje')->assertOk()
            ->assertSee('Work Time Tracker', false);

        $this->get('/aplikacje/work-time-tracker')->assertOk()
            ->assertSee('<title>Work Time Tracker – ewidencja czasu pracy | GESOFT</title>', false)
            ->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/work-time-tracker"', false)
            ->assertSee('mailto:dev@gesoft.pl', false)
            ->assertSee('/aplikacje/work-time-tracker/polityka-prywatnosci', false)
            ->assertSee('/aplikacje/work-time-tracker/regulamin', false)
            ->assertSee('/aplikacje/work-time-tracker/google-play/screen-04.png', false)
            ->assertSee('https://play.google.com/store/apps/details?id=pl.gesoft.worktimetracker', false)
            ->assertDontSee('Brak pliku:', false)
            ->assertDontSee('usun-konto', false);

        $privacy = $this->get('/aplikacje/work-time-tracker/polityka-prywatnosci');
        $privacy->assertOk();
        $privacy->assertSee('<title>Polityka prywatności Work Time Tracker | GESOFT</title>', false);
        $privacy->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/work-time-tracker/polityka-prywatnosci"', false);
        $privacy->assertSee('Aplikacja nie łączy się z serwerem', false);
        $privacy->assertSee('Work Time Tracker nie ma konta użytkownika', false);
        $privacy->assertSee('https://uodo.gov.pl', false);
        $privacy->assertSee('mailto:dev@gesoft.pl', false);
        $privacy->assertSee('2026-10-22', false);

        $terms = $this->get('/aplikacje/work-time-tracker/regulamin');
        $terms->assertOk();
        $terms->assertSee('<title>Regulamin Work Time Tracker | GESOFT</title>', false);
        $terms->assertSee('rel="canonical" href="https://gesoft.pl/aplikacje/work-time-tracker/regulamin"', false);
        $terms->assertSee('mają charakter pomocniczy', false);
        $terms->assertSee('Nie ma konta do usunięcia', false);
        $terms->assertSee('https://gesoft.pl/aplikacje/work-time-tracker/polityka-prywatnosci', false);

        $this->get('/aplikacje/work-time-tracker/usun-konto')->assertNotFound();
    }

    public function test_sitemap_lists_app_pages_without_account_deletion(): void
    {
        $path = app(SitemapWriter::class)->write();
        $xml = (string) file_get_contents($path);

        $this->assertStringContainsString('https://gesoft.pl/aplikacje</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/pintrail</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/pintrail/polityka-prywatnosci</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/pintrail/regulamin</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/warunpg/polityka-prywatnosci</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/warunpg/regulamin</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/work-time-tracker</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/work-time-tracker/polityka-prywatnosci</loc>', $xml);
        $this->assertStringContainsString('https://gesoft.pl/aplikacje/work-time-tracker/regulamin</loc>', $xml);
        $this->assertStringNotContainsString('usun-konto', $xml);
    }
}
