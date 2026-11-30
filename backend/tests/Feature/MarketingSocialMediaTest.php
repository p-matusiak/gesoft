<?php

namespace Tests\Feature;

use App\Mail\NewContactNotificationMail;
use App\Models\ContactRequest;
use App\Services\Content\SitemapWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MarketingSocialMediaTest extends TestCase
{
    use RefreshDatabase;

    private const PATH = '/uslugi/marketing-social-media';

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Http::fake();
    }

    private function inquiry(array $overrides = []): array
    {
        return array_merge([
            'source' => 'marketing-social-media',
            'name' => 'Anna Nowak / Kwiaciarnia Róża',
            'email' => 'anna@example.com',
            'phone' => '+48 600 100 200',
            'package' => 'Pakiet Rozszerzony',
            'channels' => ['Facebook', 'Instagram'],
            'ads' => true,
            'message' => 'Prowadzimy kwiaciarnię i chcemy regularnie publikować na FB i IG.',
        ], $overrides);
    }

    public function test_page_is_server_rendered_with_seo_tags(): void
    {
        $page = $this->get(self::PATH);

        $page->assertOk();
        $page->assertSee('<title>Marketing i Social Media – prowadzenie profili FB, IG, TikTok | GESOFT</title>', false);
        $page->assertSee('rel="canonical" href="https://gesoft.pl'.self::PATH.'"', false);
        $page->assertSee('name="description" content="Prowadzenie profili firmowych na Facebooku, Instagramie, TikToku i X', false);
        $page->assertSee('<h1>Marketing i Social Media</h1>', false);
        $page->assertSee('Pakiet Podstawowy — 990 zł netto / mies.', false);
        $page->assertSee('Pakiet Rozszerzony — 1 490 zł netto / mies.', false);
        $page->assertSee('Pakiet Premium — 1 990 zł netto / mies.', false);
        $page->assertSee('"@type": "BreadcrumbList"', false);
        $page->assertSee('"@type": "OfferCatalog"', false);
        $page->assertDontSee('dron', false);
    }

    public function test_page_has_english_version(): void
    {
        $page = $this->get(self::PATH.'?lang=en');

        $page->assertOk();
        $page->assertSee('<h1>Marketing &amp; Social Media</h1>', false);
        $page->assertSee('rel="canonical" href="https://gesoft.pl'.self::PATH.'?lang=en"', false);
    }

    public function test_services_listing_and_crawler_nav_link_to_the_page(): void
    {
        $this->get('/uslugi')->assertOk()->assertSee('https://gesoft.pl'.self::PATH, false);
        $this->get('/kontakt')->assertOk()->assertSee('https://gesoft.pl'.self::PATH, false);
    }

    public function test_sitemap_lists_the_page_and_privacy_policy(): void
    {
        $path = app(SitemapWriter::class)->write();
        $xml = file_get_contents($path);

        $this->assertStringContainsString('<loc>https://gesoft.pl'.self::PATH.'</loc>', $xml);
        $this->assertStringContainsString('<loc>https://gesoft.pl/polityka-prywatnosci</loc>', $xml);
    }

    public function test_privacy_policy_is_public(): void
    {
        $page = $this->get('/polityka-prywatnosci');

        $page->assertOk();
        $page->assertSee('<title>Polityka prywatności i plików cookie | GESOFT</title>', false);
        $page->assertSee('rel="canonical" href="https://gesoft.pl/polityka-prywatnosci"', false);
        $page->assertSee('Google Consent Mode v2', false);
    }

    public function test_spa_shell_does_not_load_google_tags_before_consent(): void
    {
        $html = file_get_contents(base_path('../frontend/index.html'));

        $this->assertStringNotContainsString('googletagmanager.com', $html);
    }

    public function test_valid_inquiry_is_stored_and_sent_to_gesoft(): void
    {
        $response = $this->postJson('/api/contact', $this->inquiry());

        $response->assertCreated();
        $stored = ContactRequest::sole();
        $this->assertSame('anna@example.com', $stored->email);
        $this->assertSame('+48 600 100 200', $stored->phone);
        $this->assertStringContainsString('Zapytanie ze strony usługi: Marketing i Social Media', $stored->message);
        $this->assertStringContainsString('Imię / firma: Anna Nowak / Kwiaciarnia Róża', $stored->message);
        $this->assertStringContainsString('Pakiet: Pakiet Rozszerzony', $stored->message);
        $this->assertStringContainsString('Kanały: Facebook, Instagram', $stored->message);
        $this->assertStringContainsString('Kampanie płatne: tak', $stored->message);
        $this->assertStringEndsWith('chcemy regularnie publikować na FB i IG.', $stored->message);

        Mail::assertSent(NewContactNotificationMail::class, fn ($mail) => $mail->envelope()->subject === 'Nowe zapytanie: Marketing i Social Media');
    }

    public function test_inquiry_requires_name_valid_email_and_message(): void
    {
        $this->postJson('/api/contact', $this->inquiry(['name' => '', 'email' => 'not-an-email', 'message' => 'krótko']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->assertSame(0, ContactRequest::count());
        Mail::assertNothingSent();
    }

    public function test_inquiry_rejects_bad_phone_unknown_channel_and_unknown_service(): void
    {
        $this->postJson('/api/contact', $this->inquiry(['phone' => 'zadzwoń wieczorem']))
            ->assertUnprocessable()->assertJsonValidationErrors(['phone']);

        $this->postJson('/api/contact', $this->inquiry(['channels' => ['MySpace']]))
            ->assertUnprocessable()->assertJsonValidationErrors(['channels.0']);

        $this->postJson('/api/contact', $this->inquiry(['source' => 'nie-ma-takiej-uslugi']))
            ->assertUnprocessable()->assertJsonValidationErrors(['source']);

        $this->assertSame(0, ContactRequest::count());
    }

    public function test_plain_contact_form_still_works_without_service_fields(): void
    {
        $this->postJson('/api/contact', [
            'email' => 'klient@example.com',
            'phone' => '517-123-374 wew. 5',
            'message' => 'Dzień dobry, proszę o wycenę systemu rezerwacji.',
        ])->assertCreated();

        $stored = ContactRequest::sole();
        $this->assertSame('Dzień dobry, proszę o wycenę systemu rezerwacji.', $stored->message);
        Mail::assertSent(NewContactNotificationMail::class, fn ($mail) => $mail->envelope()->subject === 'Nowe Zapytanie');
    }
}
