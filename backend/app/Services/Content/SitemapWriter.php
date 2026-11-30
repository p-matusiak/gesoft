<?php

namespace App\Services\Content;

class SitemapWriter
{
    public function __construct(
        private InspirationCatalog $inspirations,
        private ServiceCatalog $services,
        private AppCatalog $apps,
    ) {}

    public function write(): string
    {
        $static = [
            ['loc' => 'https://gesoft.pl/', 'lastmod' => null, 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => 'https://gesoft.pl/o-nas', 'lastmod' => null, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => 'https://gesoft.pl/uslugi', 'lastmod' => null, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => 'https://gesoft.pl/technologie', 'lastmod' => null, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => 'https://gesoft.pl/technologie/laravel', 'lastmod' => '2026-11-05', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => 'https://gesoft.pl/technologie/vue-primevue', 'lastmod' => '2026-11-05', 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => 'https://gesoft.pl/portfolio', 'lastmod' => null, 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => 'https://gesoft.pl/kontakt', 'lastmod' => null, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => 'https://gesoft.pl/aplikacje', 'lastmod' => null, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => 'https://gesoft.pl/autor/pawel-matusiak', 'lastmod' => null, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => 'https://gesoft.pl/polityka-prywatnosci', 'lastmod' => null, 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        $urls = array_map(fn (array $page) => $this->urlXml(
            $page['loc'],
            $page['lastmod'],
            $page['changefreq'],
            $page['priority']
        ), $static);

        foreach ($this->services->keys() as $slug) {
            $urls[] = $this->urlXml(
                'https://gesoft.pl/uslugi/'.$slug,
                null,
                'monthly',
                '0.9'
            );
        }

        foreach ($this->inspirations->keys() as $key) {
            $urls[] = $this->urlXml(
                'https://gesoft.pl/portfolio/'.$key,
                null,
                'monthly',
                '0.7'
            );
        }

        foreach ($this->apps->keys() as $slug) {
            $urls[] = $this->urlXml('https://gesoft.pl/aplikacje/'.$slug, null, 'monthly', '0.8');
            // apps with privacyUrl/termsUrl keep their legal documents on their own site
            $app = $this->apps->find($slug);
            if (! empty($app['privacy'])) {
                $urls[] = $this->urlXml('https://gesoft.pl/aplikacje/'.$slug.'/polityka-prywatnosci', null, 'yearly', '0.5');
            }
            if (! empty($app['terms'])) {
                $urls[] = $this->urlXml('https://gesoft.pl/aplikacje/'.$slug.'/regulamin', null, 'yearly', '0.5');
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"'."\n"
            .'        xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n\n"
            .implode("\n\n", $urls)
            ."\n\n</urlset>\n";

        $public = public_path('sitemap.xml');
        file_put_contents($public, $xml);

        $frontend = base_path('../frontend/public/sitemap.xml');
        if (is_dir(dirname($frontend))) {
            file_put_contents($frontend, $xml);
        }

        return $public;
    }

    private function urlXml(string $loc, ?string $lastmod, string $changefreq, string $priority): string
    {
        $join = str_contains($loc, '?') ? '&amp;' : '?';
        $hasEnglish = ! in_array($loc, ['https://gesoft.pl/technologie/laravel', 'https://gesoft.pl/technologie/vue-primevue'], true);

        return "  <url>\n"
            ."    <loc>{$loc}</loc>\n"
            ."    <xhtml:link rel=\"alternate\" hreflang=\"pl\" href=\"{$loc}\"/>\n"
            .($hasEnglish ? "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"{$loc}{$join}lang=en\"/>\n" : '')
            ."    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$loc}\"/>\n"
            .($lastmod ? '    <lastmod>'.e($lastmod)."</lastmod>\n" : '')
            ."    <changefreq>{$changefreq}</changefreq>\n"
            ."    <priority>{$priority}</priority>\n"
            .'  </url>';
    }
}
