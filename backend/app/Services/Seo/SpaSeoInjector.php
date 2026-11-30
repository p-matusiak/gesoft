<?php

namespace App\Services\Seo;

use App\Services\Content\AppCatalog;
use App\Services\Content\ArticleRepository;
use App\Services\Content\InspirationCatalog;
use App\Services\Content\ServiceCatalog;
use Illuminate\Http\Request;

class SpaSeoInjector
{
    private const BASE_URL = 'https://gesoft.pl';

    public function __construct(
        private ArticleRepository $articles,
        private InspirationCatalog $inspirations,
        private ServiceCatalog $services,
        private AppCatalog $apps,
    ) {}

    public function inject(string $html, Request $request): array
    {
        $locale = $request->query('lang') === 'en' ? 'en' : 'pl';
        $path = '/'.ltrim($request->path(), '/');
        if ($path === '/index.php') {
            $path = '/';
        }

        $seo = $this->resolve($path, $locale, $request->query('kategoria'));

        if ($seo === null) {
            return [$html, 200];
        }

        $html = $this->replaceTitle($html, $seo['title']);
        $htmlLang = $seo['htmlLang'] ?? $locale;
        $ogTitle = $seo['ogTitle'] ?? $seo['title'];
        $ogDescription = $seo['ogDescription'] ?? $seo['description'];
        $html = preg_replace('/<html lang="[^"]*">/', '<html lang="'.$htmlLang.'">', $html, 1) ?? $html;
        $html = $this->replaceMeta($html, 'description', $seo['description']);
        $html = $this->replaceMeta($html, 'keywords', $seo['keywords']);
        $html = $this->replaceMeta($html, 'robots', $seo['robots']);
        $html = $this->replaceMeta($html, 'og:title', $ogTitle, true);
        $html = $this->replaceMeta($html, 'og:description', $ogDescription, true);
        $html = $this->replaceMeta($html, 'og:type', $seo['ogType'], true);
        $html = $this->replaceMeta($html, 'og:url', $seo['url'], true);
        if (! empty($seo['image'])) {
            $html = $this->replaceMeta($html, 'og:image', $seo['image'], true);
            $html = $this->replaceMeta($html, 'twitter:image', $seo['image']);
        }
        if (! empty($seo['imageWidth'])) {
            $html = $this->replaceMeta($html, 'og:image:width', (string) $seo['imageWidth'], true);
            $html = $this->replaceMeta($html, 'og:image:height', (string) $seo['imageHeight'], true);
        }
        $html = $this->replaceMeta($html, 'twitter:title', $ogTitle);
        $html = $this->replaceMeta($html, 'twitter:description', $ogDescription);
        $html = $this->replaceLink($html, 'canonical', $seo['url']);
        $html = $this->replaceHreflang($html, $seo['path']);
        if ($seo['singleLanguage'] ?? false) {
            $html = preg_replace('/<link rel="alternate" hreflang="en" href="[^"]*">/', '', $html) ?? $html;
        }
        $html = $this->replaceJsonLd($html, $seo['jsonLd']);
        $html = $this->replaceNoscript($html, $seo['noscript']);

        return [$html, $seo['status']];
    }

    private function resolve(string $path, string $locale, mixed $category): ?array
    {
        if (str_starts_with($path, '/admin')) {
            return [
                'title' => 'GESOFT',
                'description' => '',
                'keywords' => 'GESOFT',
                'path' => $path,
                'url' => $this->localeUrl('/', 'pl'),
                'ogType' => 'website',
                'robots' => 'noindex, nofollow',
                'status' => 200,
                'jsonLd' => $this->organizationJsonLd($locale),
                'noscript' => $this->defaultNoscript($locale),
            ];
        }

        if (preg_match('#^/technologie/(laravel|vue-primevue)$#', $path, $technology)) {
            return $this->technologyGuideSeo($technology[1]);
        }

        if (preg_match('#^/portfolio/([A-Za-z0-9_-]+)$#', $path, $matches)) {
            return $this->inspirationSeo($matches[1], $locale);
        }

        if ($path === '/portfolio') {
            return $this->portfolioListingSeo($locale);
        }

        if (preg_match('#^/uslugi/([a-z0-9-]+)$#', $path, $matches)) {
            return $this->serviceSeo($matches[1], $locale);
        }

        if ($path === '/autor/pawel-matusiak') {
            return $this->authorSeo($locale);
        }

        if ($path === '/aplikacje' || str_starts_with($path, '/aplikacje/')) {
            $appPage = $this->appSeo($path);
            if ($appPage !== null) {
                return $appPage;
            }
        }

        if ($this->isPublicPage($path)) {
            return $this->baseSeo($path, $locale);
        }

        return [
            'title' => $locale === 'en' ? 'Page not found | GESOFT' : 'Nie znaleziono strony | GESOFT',
            'description' => $locale === 'en'
                ? 'This page does not exist or has been moved.'
                : 'Ta strona nie istnieje albo została przeniesiona.',
            'keywords' => 'GESOFT',
            'path' => $path,
            'url' => $this->localeUrl($path, $locale),
            'ogType' => 'website',
            'robots' => 'noindex, nofollow',
            'status' => 404,
            'jsonLd' => $this->organizationJsonLd($locale),
            'noscript' => view('seo.noscript-missing', ['locale' => $locale])->render(),
        ];
    }

    private function technologyGuideSeo(string $slug): array
    {
        $guide = json_decode((string) file_get_contents(base_path('../frontend/src/data/'.$slug.'-guide.json')), true);
        $url = self::BASE_URL.'/technologie/'.$slug;

        return [
            'title' => $guide['seoTitle'],
            'description' => $guide['description'],
            'keywords' => $guide['title'].', aplikacje biznesowe, GESOFT',
            'path' => '/technologie/'.$slug,
            'url' => $url,
            'ogType' => 'article',
            'image' => self::BASE_URL.$guide['photos'][0]['src'],
            'imageWidth' => 1600,
            'imageHeight' => 1067,
            'robots' => 'index, follow',
            'status' => 200,
            'htmlLang' => 'pl',
            'singleLanguage' => true,
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'TechArticle',
                'headline' => $guide['title'],
                'description' => $guide['description'],
                'url' => $url,
                'mainEntityOfPage' => $url,
                'inLanguage' => 'pl-PL',
                'articleSection' => 'Technologie',
                'datePublished' => $guide['updated'],
                'dateModified' => $guide['updated'],
                'image' => self::BASE_URL.$guide['photos'][0]['src'],
                'author' => ['@type' => 'Organization', 'name' => 'GESOFT', 'url' => self::BASE_URL],
                'publisher' => ['@type' => 'Organization', 'name' => 'GESOFT', 'url' => self::BASE_URL],
                'citation' => array_values(array_unique(array_merge(...array_map(fn ($section) => array_column($section['sources'], 'url'), $guide['sections'])))),
            ],
            'noscript' => view('seo.noscript-technology-guide', ['guide' => $guide])->render(),
        ];
    }

    private function baseSeo(string $seoPath, string $locale, ?string $canonicalPath = null): array
    {
        $path = $canonicalPath ?? $seoPath;
        $copy = $this->pageSeo($seoPath, $locale);

        return [
            'title' => $copy['title'],
            'description' => $copy['description'],
            'keywords' => $copy['keywords'],
            'path' => $path,
            'url' => $this->localeUrl($path, $locale),
            'ogType' => 'website',
            'robots' => 'index, follow',
            'status' => 200,
            'jsonLd' => $this->organizationJsonLd($locale),
            'noscript' => $this->pageNoscript($seoPath, $locale),
        ];
    }

    private function isPublicPage(string $path): bool
    {
        return in_array($path, ['/', '/o-nas', '/uslugi', '/technologie', '/portfolio', '/kontakt', '/polityka-prywatnosci'], true);
    }

    private function pageNoscript(string $path, string $locale): string
    {
        $services = $this->services->all($locale);

        return match ($path) {
            '/' => view('seo.noscript-home', ['locale' => $locale, 'services' => $services])->render(),
            '/kontakt' => view('seo.noscript-contact', ['locale' => $locale])->render(),
            '/o-nas' => view('seo.noscript-about', ['locale' => $locale])->render(),
            '/uslugi' => view('seo.noscript-services', ['locale' => $locale, 'services' => $services])->render(),
            '/technologie' => view('seo.noscript-technologies', ['locale' => $locale])->render(),
            '/polityka-prywatnosci' => view('seo.noscript-privacy', ['policy' => $this->privacyPolicy($locale), 'locale' => $locale])->render(),
            default => $this->defaultNoscript($locale),
        };
    }

    private function listingSeo(array $defaults, string $locale, ?string $category): array
    {
        $allowed = ['industry', 'laravel', 'security', 'business'];
        $category = in_array($category, $allowed, true) ? $category : null;
        $listed = $this->articles->listed($locale, $category);

        $labels = [
            'industry' => $locale === 'en' ? 'industry' : 'branża',
            'laravel' => 'Laravel',
            'security' => $locale === 'en' ? 'security' : 'bezpieczeństwo',
            'business' => $locale === 'en' ? 'business' : 'biznes',
        ];

        if ($category) {
            $defaults['title'] = $locale === 'en'
                ? 'Articles: '.$labels[$category].' - GESOFT'
                : 'Artykuły: '.$labels[$category].' - GESOFT';
        }

        $defaults['jsonLd'] = [
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            'name' => $defaults['title'],
            'description' => $defaults['description'],
            'url' => $this->localeUrl('/artykuly', $locale),
            'inLanguage' => $locale === 'en' ? 'en-US' : 'pl-PL',
            'publisher' => ['@type' => 'Organization', 'name' => 'GESOFT', 'url' => self::BASE_URL],
            'blogPost' => array_map(fn (array $article) => [
                '@type' => 'BlogPosting',
                'headline' => $article['title'] ?? '',
                'url' => self::BASE_URL.'/artykuly/'.($article['slug'] ?? ''),
                'datePublished' => $article['publishedAt'] ?? null,
            ], $listed),
        ];

        $defaults['noscript'] = view('seo.noscript-listing', [
            'title' => $defaults['title'],
            'description' => $defaults['description'],
            'articles' => $listed,
            'locale' => $locale,
        ])->render();

        return $defaults;
    }

    private function portfolioListingSeo(string $locale): array
    {
        $defaults = $this->baseSeo('/portfolio', $locale);
        $inspirations = $this->inspirations->all($locale);

        $defaults['jsonLd'] = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $defaults['title'],
            'description' => $defaults['description'],
            'url' => $this->localeUrl('/portfolio', $locale),
            'inLanguage' => $locale === 'en' ? 'en-US' : 'pl-PL',
            'hasPart' => array_map(fn (array $item) => [
                '@type' => 'CreativeWork',
                'name' => $item['title'],
                'url' => $this->localeUrl('/portfolio/'.$item['key'], $locale),
            ], $inspirations),
        ];

        $defaults['noscript'] = view('seo.noscript-portfolio', [
            'title' => $defaults['title'],
            'description' => $defaults['description'],
            'inspirations' => $inspirations,
            'locale' => $locale,
        ])->render();

        return $defaults;
    }

    private function inspirationSeo(string $key, string $locale): array
    {
        $inspiration = $this->inspirations->find($key, $locale);
        $path = '/portfolio/'.$key;

        if (! $inspiration) {
            return [
                'title' => $locale === 'en' ? 'Inspiration not found | GESOFT' : 'Nie znaleziono inspiracji | GESOFT',
                'description' => $locale === 'en'
                    ? 'This inspiration does not exist or has been moved.'
                    : 'Ta inspiracja nie istnieje albo została przeniesiona.',
                'keywords' => 'GESOFT',
                'path' => $path,
                'url' => $this->localeUrl($path, $locale),
                'ogType' => 'website',
                'robots' => 'noindex, nofollow',
                'status' => 404,
                'jsonLd' => $this->organizationJsonLd($locale),
                'noscript' => view('seo.noscript-missing', ['locale' => $locale])->render(),
            ];
        }

        $title = $locale === 'en'
            ? $inspiration['title'].' — inspiration | GESOFT'
            : $inspiration['title'].' — inspiracja | GESOFT';
        $description = $inspiration['description'] !== ''
            ? $inspiration['description']
            : ($locale === 'en'
                ? 'Project example from GESOFT: '.$inspiration['title']
                : 'Przykład projektu GESOFT: '.$inspiration['title']);
        $url = $this->localeUrl($path, $locale);
        $image = self::BASE_URL.$inspiration['image'];

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $inspiration['title'].', inspiracje, GESOFT',
            'path' => $path,
            'url' => $url,
            'ogType' => 'website',
            'image' => $image,
            'robots' => 'index, follow',
            'status' => 200,
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => $inspiration['title'],
                'headline' => $title,
                'description' => $description,
                'url' => $url,
                'inLanguage' => $locale === 'en' ? 'en-US' : 'pl-PL',
                'image' => $image,
                'isPartOf' => [
                    '@type' => 'WebSite',
                    'name' => 'GESOFT',
                    'url' => self::BASE_URL,
                ],
                'about' => [
                    '@type' => 'CreativeWork',
                    'name' => $inspiration['title'],
                    'description' => $description,
                ],
            ],
            'noscript' => view('seo.noscript-inspiration', [
                'inspiration' => $inspiration,
                'locale' => $locale,
            ])->render(),
        ];
    }

    private function serviceSeo(string $slug, string $locale): array
    {
        $service = $this->services->find($slug, $locale);
        $path = '/uslugi/'.$slug;

        if (! $service) {
            return [
                'title' => $locale === 'en' ? 'Service not found | GESOFT' : 'Nie znaleziono usługi | GESOFT',
                'description' => $locale === 'en'
                    ? 'This service page does not exist or has been moved.'
                    : 'Ta strona usługi nie istnieje albo została przeniesiona.',
                'keywords' => 'GESOFT',
                'path' => $path,
                'url' => $this->localeUrl($path, $locale),
                'ogType' => 'website',
                'robots' => 'noindex, nofollow',
                'status' => 404,
                'jsonLd' => $this->organizationJsonLd($locale),
                'noscript' => view('seo.noscript-missing', ['locale' => $locale])->render(),
            ];
        }

        $url = $this->localeUrl($path, $locale);
        $faq = $service['faq'] ?? [];
        $serviceLd = [
            '@type' => 'Service',
            'name' => $service['h1'],
            'description' => $service['description'],
            'url' => $url,
            'provider' => $this->organizationJsonLd($locale),
            'areaServed' => 'PL',
        ];
        if (! empty($service['packages'])) {
            $serviceLd['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => $service['packagesTitle'] ?? $service['h1'],
                'itemListElement' => array_map(fn (array $package) => [
                    '@type' => 'Offer',
                    'name' => $package['name'],
                    'description' => $package['channels'] ?? '',
                    'priceSpecification' => [
                        '@type' => 'UnitPriceSpecification',
                        'price' => preg_replace('/\D/', '', (string) $package['price']),
                        'priceCurrency' => 'PLN',
                        'valueAddedTaxIncluded' => false,
                        'unitText' => $locale === 'en' ? 'month' : 'miesiąc',
                    ],
                ], $service['packages']),
            ];
        }
        $breadcrumb = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'GESOFT', 'item' => $this->localeUrl('/', $locale)],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $locale === 'en' ? 'Services' : 'Usługi', 'item' => $this->localeUrl('/uslugi', $locale)],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $service['navLabel'], 'item' => $url],
            ],
        ];
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => [$this->organizationJsonLd($locale), $serviceLd, $breadcrumb],
        ];
        if ($faq !== []) {
            $jsonLd['@graph'][] = [
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn (array $item) => [
                    '@type' => 'Question',
                    'name' => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']],
                ], $faq),
            ];
        }

        return [
            'title' => $service['seoTitle'],
            'description' => $service['description'],
            'keywords' => $service['keywords'],
            'path' => $path,
            'url' => $url,
            'ogType' => 'website',
            'robots' => 'index, follow',
            'status' => 200,
            'jsonLd' => $jsonLd,
            'noscript' => view('seo.noscript-service', [
                'service' => $service,
                'relatedArticles' => [],
                'locale' => $locale,
            ])->render(),
        ];
    }

    private function authorSeo(string $locale): array
    {
        $path = '/autor/pawel-matusiak';
        $title = $locale === 'en'
            ? 'Paweł Matusiak — founder, GESOFT'
            : 'Paweł Matusiak — założyciel GESOFT';
        $description = $locale === 'en'
            ? 'Paweł Matusiak designs and ships Laravel, Vue.js and Android applications at GESOFT.'
            : 'Paweł Matusiak projektuje i wdraża aplikacje Laravel, Vue.js i Android w GESOFT.';

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => 'Paweł Matusiak, GESOFT, Laravel, Vue.js, Android',
            'path' => $path,
            'url' => $this->localeUrl($path, $locale),
            'ogType' => 'profile',
            'robots' => 'index, follow',
            'status' => 200,
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'ProfilePage',
                'mainEntity' => $this->personJsonLd($locale),
                'url' => $this->localeUrl($path, $locale),
            ],
            'noscript' => view('seo.noscript-author', [
                'locale' => $locale,
                'articles' => [],
            ])->render(),
        ];
    }

    private function articleSeo(array $defaults, string $slug, string $locale): array
    {
        $raw = $this->articles->find($slug);

        if (! $raw) {
            $defaults['status'] = 404;
            $defaults['robots'] = 'noindex, nofollow';
            $defaults['title'] = $locale === 'en' ? 'Article not found | GESOFT' : 'Nie znaleziono artykułu | GESOFT';
            $defaults['description'] = $locale === 'en'
                ? 'This article does not exist or has been moved.'
                : 'Ten artykuł nie istnieje albo został przeniesiony.';
            $defaults['keywords'] = 'GESOFT';
            $defaults['noscript'] = view('seo.noscript-missing', ['locale' => $locale])->render();

            return $defaults;
        }

        $article = $this->articles->localized($raw, $locale);
        $url = $this->localeUrl('/artykuly/'.$slug, $locale);

        $defaults['title'] = $article['seoTitle'] ?? $article['title'];
        $defaults['description'] = $article['seoDescription'] ?? $article['excerpt'] ?? '';
        $defaults['keywords'] = $article['keywords'] ?? 'Laravel, GESOFT';
        $defaults['url'] = $url;
        $defaults['ogType'] = 'article';
        $defaults['jsonLd'] = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $article['title'] ?? '',
            'description' => $defaults['description'],
            'datePublished' => $article['publishedAt'] ?? null,
            'dateModified' => $article['updatedAt'] ?? $article['publishedAt'] ?? null,
            'inLanguage' => $locale === 'en' ? 'en-US' : 'pl-PL',
            'image' => self::BASE_URL.'/og-image.png',
            'author' => $this->personJsonLd($locale),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'GESOFT',
                'logo' => ['@type' => 'ImageObject', 'url' => self::BASE_URL.'/logo.png'],
            ],
            'mainEntityOfPage' => $url,
            'keywords' => $defaults['keywords'],
        ];

        $faqs = [];
        foreach ($article['content'] ?? [] as $block) {
            if (($block['type'] ?? '') === 'faq') {
                foreach ($block['items'] ?? [] as $item) {
                    if (! empty($item['q']) && ! empty($item['a'])) {
                        $faqs[] = $item;
                    }
                }
            }
        }

        if ($faqs !== []) {
            $defaults['jsonLd'] = [
                '@context' => 'https://schema.org',
                '@graph' => [
                    $defaults['jsonLd'],
                    [
                        '@type' => 'FAQPage',
                        'mainEntity' => array_map(fn (array $item) => [
                            '@type' => 'Question',
                            'name' => $item['q'],
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $item['a'],
                            ],
                        ], $faqs),
                    ],
                ],
            ];
        }

        $defaults['noscript'] = view('seo.noscript-article', [
            'article' => $article,
            'bodyHtml' => $this->blocksToHtml($article['content'] ?? [], $locale),
            'locale' => $locale,
            'relatedService' => $this->services->relatedForArticle($article, $locale),
        ])->render();

        return $defaults;
    }

    private function appSeo(string $path): ?array
    {
        if ($path === '/aplikacje') {
            $apps = $this->apps->all();

            return [
                'title' => 'Nasze oprogramowanie | GESOFT',
                'description' => 'Oprogramowanie tworzone i rozwijane przez GESOFT. Każda aplikacja ma opis, funkcje, politykę prywatności i regulamin.',
                'keywords' => 'aplikacje, GESOFT, '.implode(', ', array_column($apps, 'name')).', Android',
                'path' => $path,
                'url' => self::BASE_URL.'/aplikacje',
                'ogType' => 'website',
                'robots' => 'index, follow',
                'status' => 200,
                'htmlLang' => 'pl',
                'jsonLd' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => 'Nasze oprogramowanie | GESOFT',
                    'url' => self::BASE_URL.'/aplikacje',
                    'isPartOf' => self::BASE_URL,
                    'mainEntity' => array_map(fn (array $app) => [
                        '@type' => 'SoftwareApplication',
                        'name' => $app['name'],
                        'url' => self::BASE_URL.'/aplikacje/'.$app['slug'],
                        'operatingSystem' => $app['operatingSystem'] ?? 'Android',
                        'applicationCategory' => $app['applicationCategory'] ?? 'TravelApplication',
                    ], $apps),
                ],
                'noscript' => view('seo.noscript-apps', [
                    'apps' => $apps,
                    'catalog' => $this->apps,
                    'locale' => 'pl',
                ])->render(),
            ];
        }

        if (! preg_match('#^/aplikacje/([a-z0-9-]+)(?:/(polityka-prywatnosci|regulamin))?$#', $path, $matches)) {
            return null;
        }

        $app = $this->apps->find($matches[1]);
        if ($app === null) {
            return null;
        }

        $documentKey = $matches[2] ?? null;
        if ($documentKey === 'polityka-prywatnosci') {
            return empty($app['privacy']) ? null : $this->appDocumentSeo($app, $app['privacy'], $path);
        }
        if ($documentKey === 'regulamin') {
            return empty($app['terms']) ? null : $this->appDocumentSeo($app, $app['terms'], $path);
        }

        $image = self::BASE_URL.$app['ogImage'];

        return [
            'title' => $app['seoTitle'],
            'description' => $app['seoDescription'],
            'keywords' => $app['keywords'],
            'path' => $path,
            'url' => $app['canonical'],
            'ogTitle' => $app['ogTitle'],
            'ogDescription' => $app['ogDescription'],
            'image' => $image,
            'imageWidth' => $app['ogImageWidth'],
            'imageHeight' => $app['ogImageHeight'],
            'ogType' => 'website',
            'robots' => 'index, follow',
            'status' => 200,
            'htmlLang' => 'pl',
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@graph' => [
                    $this->organizationJsonLd('pl'),
                    [
                        '@type' => 'SoftwareApplication',
                        'name' => $app['name'],
                        'description' => $app['seoDescription'],
                        'url' => $app['canonical'],
                        'operatingSystem' => $app['operatingSystem'] ?? 'Android 8.0',
                        'applicationCategory' => $app['applicationCategory'] ?? 'TravelApplication',
                        'offers' => [
                            '@type' => 'Offer',
                            'price' => '0',
                            'priceCurrency' => 'PLN',
                        ],
                        'publisher' => [
                            '@type' => 'Organization',
                            'name' => $app['publisherName'],
                            'url' => self::BASE_URL,
                        ],
                    ],
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => self::BASE_URL],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Nasze oprogramowanie', 'item' => self::BASE_URL.'/aplikacje'],
                            ['@type' => 'ListItem', 'position' => 3, 'name' => $app['name'], 'item' => $app['canonical']],
                        ],
                    ],
                ],
            ],
            'noscript' => view('seo.noscript-app', [
                'app' => $app,
                'catalog' => $this->apps,
                'locale' => 'pl',
            ])->render(),
        ];
    }

    private function appDocumentSeo(array $app, array $document, string $path): array
    {
        return [
            'title' => $document['seoTitle'],
            'description' => $document['seoDescription'],
            'keywords' => $document['seoTitle'].', '.$app['name'].', GESOFT',
            'path' => $path,
            'url' => $document['canonical'],
            'ogType' => 'article',
            'robots' => 'index, follow',
            'status' => 200,
            'htmlLang' => 'pl',
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'WebPage',
                'name' => $document['seoTitle'],
                'description' => $document['seoDescription'],
                'url' => $document['canonical'],
                'inLanguage' => 'pl-PL',
                'dateModified' => $document['modified'] ?? '2026-10-20',
                'isPartOf' => self::BASE_URL.'/aplikacje/'.$app['slug'],
            ],
            'noscript' => view('seo.noscript-app-document', [
                'app' => $app,
                'document' => $document,
                'locale' => 'pl',
            ])->render(),
        ];
    }

    private function pageSeo(string $path, string $locale): array
    {
        $pages = [
            '/' => [
                'pl' => ['title' => 'GESOFT — aplikacje webowe i Android dla firm | wycena 24h', 'description' => 'GESOFT projektuje i wdraża aplikacje Laravel i Vue.js, Android, rezerwacje i KSeF. Bezpłatna wycena w 24 godziny, 6 miesięcy gwarancji.', 'keywords' => 'aplikacje webowe, oprogramowanie dla firm, Laravel, Vue.js, Android, KSeF, GESOFT'],
                'en' => ['title' => 'GESOFT — web and Android apps for companies | quote in 24h', 'description' => 'GESOFT designs and ships Laravel and Vue.js apps, Android, bookings and KSeF. Free quote within 24 hours, 6-month warranty.', 'keywords' => 'web applications, software for companies, Laravel, Vue.js, Android, KSeF, GESOFT'],
            ],
            '/o-nas' => [
                'pl' => ['title' => 'O nas - GESOFT | Paweł Matusiak', 'description' => 'GESOFT — software house. Projektujemy i wdrażamy aplikacje Laravel, Vue.js i Android. Wycena w 24 godziny, 6 miesięcy gwarancji.', 'keywords' => 'o nas, GESOFT, zespół, doświadczenie, firma programistyczna, web development'],
                'en' => ['title' => 'About - GESOFT | Paweł Matusiak', 'description' => 'GESOFT software house. We design and ship Laravel, Vue.js and Android apps. Quote in 24 hours, 6-month warranty.', 'keywords' => 'about us, GESOFT, team, experience, software company, web development'],
            ],
            '/uslugi' => [
                'pl' => ['title' => 'Usługi - GESOFT | Strony, aplikacje, sklepy, CRM', 'description' => 'Usługi GESOFT: strony internetowe, aplikacje webowe, sklepy, systemy CRM/ERP, integracje API, marketing i social media, fotografia, filmowanie dronem.', 'keywords' => 'usługi, strony internetowe, aplikacje webowe, sklepy online, CRM, ERP, API, marketing, social media, fotografia, dron, SEO'],
                'en' => ['title' => 'Services - GESOFT | Websites, Apps, E-commerce, CRM', 'description' => 'GESOFT services: websites, web applications, online stores, CRM/ERP systems, API integrations, marketing and social media, photography, drone footage.', 'keywords' => 'services, websites, web applications, online stores, CRM, ERP, API, marketing, social media, photography, drone, SEO'],
            ],
            '/technologie' => [
                'pl' => ['title' => 'Technologie - GESOFT | Laravel, Vue.js, PHP, MySQL', 'description' => 'Poznaj technologie, których używamy: Laravel, Vue.js 3, PHP 8, MySQL 8, TailwindCSS, Docker, Redis, Nginx. Sprawdzone i wydajne rozwiązania.', 'keywords' => 'technologie, Laravel, Vue.js, PHP, MySQL, TailwindCSS, Docker, Redis, Nginx, stack technologiczny'],
                'en' => ['title' => 'Technologies - GESOFT | Laravel, Vue.js, PHP, MySQL', 'description' => 'Discover our tech stack: Laravel, Vue.js 3, PHP 8, MySQL 8, TailwindCSS, Docker, Redis, Nginx. Proven and efficient solutions.', 'keywords' => 'technologies, Laravel, Vue.js, PHP, MySQL, TailwindCSS, Docker, Redis, Nginx, tech stack'],
            ],
            '/portfolio' => [
                'pl' => ['title' => 'Inspiracje - GESOFT | Przykłady projektów', 'description' => 'Przykłady projektów które możemy zbudować: systemy CRM, sklepy internetowe, aplikacje webowe, strony firmowe, aplikacje mobilne Android.', 'keywords' => 'inspiracje, przykłady projektów, CRM, sklepy internetowe, aplikacje webowe, aplikacje Android, strony firmowe'],
                'en' => ['title' => 'Inspirations - GESOFT | Project Examples', 'description' => 'Project examples we can build: CRM systems, e-commerce stores, web applications, corporate websites, Android mobile apps.', 'keywords' => 'inspirations, project examples, CRM, e-commerce, web apps, Android apps, corporate websites'],
            ],
            '/kontakt' => [
                'pl' => ['title' => 'Kontakt - GESOFT | Napisz do nas', 'description' => 'Skontaktuj się z nami! Opisz swój projekt, a my przygotujemy bezpłatną wycenę. Email: biuro@gesoft.pl, Tel: +48 517 123 374.', 'keywords' => 'kontakt, GESOFT, wycena, projekt, email, telefon, formularz kontaktowy'],
                'en' => ['title' => 'Contact - GESOFT | Get in Touch', 'description' => 'Contact us! Describe your project and we will prepare a free quote. Email: biuro@gesoft.pl, Phone: +48 517 123 374.', 'keywords' => 'contact, GESOFT, quote, project, email, phone, contact form'],
            ],
            '/artykuly' => [
                'pl' => ['title' => 'Artykuły: system rezerwacji, restauracja, salon, gabinet | GESOFT', 'description' => 'Artykuły dla właścicieli firm: system rezerwacji stolików, zamówienia online bez prowizji, program do salonu, e-rejestracja, warsztat, panel B2B.', 'keywords' => 'system rezerwacji online, program do restauracji, salon fryzjerski, gabinet lekarski, panel B2B, oprogramowanie na zamówienie, GESOFT'],
                'en' => ['title' => 'Articles: booking systems, restaurants, salons, clinics | GESOFT', 'description' => 'Articles for business owners: table booking, commission-free online orders, salon software, clinic e-registration, workshops, B2B portals.', 'keywords' => 'online booking system, restaurant software, hair salon, medical clinic, B2B portal, custom software, GESOFT'],
            ],
            '/autor/pawel-matusiak' => [
                'pl' => ['title' => 'Paweł Matusiak — założyciel GESOFT', 'description' => 'Paweł Matusiak projektuje i wdraża aplikacje Laravel, Vue.js i Android w GESOFT.', 'keywords' => 'Paweł Matusiak, GESOFT, Laravel, Vue.js'],
                'en' => ['title' => 'Paweł Matusiak — founder, GESOFT', 'description' => 'Paweł Matusiak designs and ships Laravel, Vue.js and Android applications at GESOFT.', 'keywords' => 'Paweł Matusiak, GESOFT, Laravel, Vue.js'],
            ],
        ];

        if ($path === '/polityka-prywatnosci') {
            $policy = $this->privacyPolicy($locale);

            return [
                'title' => $policy['seoTitle'],
                'description' => $policy['description'],
                'keywords' => $locale === 'en' ? 'privacy policy, cookies, GDPR, GESOFT' : 'polityka prywatności, cookies, RODO, GESOFT',
            ];
        }

        return $pages[$path][$locale] ?? $pages['/'][$locale];
    }

    /** Site privacy & cookie policy, shared with the SPA (frontend/src/data/privacy-policy.json). */
    private function privacyPolicy(string $locale): array
    {
        $path = dirname(base_path()).'/frontend/src/data/privacy-policy.json';
        $decoded = is_file($path) ? json_decode((string) file_get_contents($path), true) : null;
        $policy = is_array($decoded) ? ($decoded[$locale] ?? $decoded['pl'] ?? null) : null;

        return is_array($policy) ? $policy : [
            'seoTitle' => 'Polityka prywatności | GESOFT',
            'description' => 'Polityka prywatności i plików cookie strony gesoft.pl.',
            'title' => 'Polityka prywatności',
            'updated' => '',
            'sections' => [],
        ];
    }

    private function organizationJsonLd(string $locale): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'GESOFT',
            'legalName' => 'GESOFT Paweł Matusiak',
            'url' => self::BASE_URL,
            'logo' => self::BASE_URL.'/logo.png',
            'email' => 'biuro@gesoft.pl',
            'telephone' => '+48-517-123-374',
            'taxID' => '9372553467',
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'PL',
            ],
            'founder' => $this->personJsonLd($locale),
            'description' => $locale === 'en'
                ? 'Custom web applications, Laravel, Vue.js and Android for companies'
                : 'Dedykowane aplikacje webowe, Laravel, Vue.js i Android dla firm',
        ];
    }

    private function personJsonLd(string $locale): array
    {
        return [
            '@type' => 'Person',
            'name' => 'Paweł Matusiak',
            'url' => $this->localeUrl('/autor/pawel-matusiak', $locale),
            'jobTitle' => $locale === 'en' ? 'Founder / software developer' : 'Założyciel / programista',
            'worksFor' => [
                '@type' => 'Organization',
                'name' => 'GESOFT',
                'url' => self::BASE_URL,
            ],
        ];
    }

    private function defaultNoscript(string $locale): string
    {
        return view('seo.noscript-default', ['locale' => $locale])->render();
    }

    private function blocksToHtml(array $blocks, string $locale = 'pl'): string
    {
        $html = '';
        $faqHeading = $locale === 'en' ? 'Frequently asked questions' : 'Najczęściej zadawane pytania';

        foreach ($blocks as $block) {
            $type = $block['type'] ?? '';
            $html .= match ($type) {
                'h2' => '<h2>'.e($block['text'] ?? '').'</h2>',
                'h3' => '<h3>'.e($block['text'] ?? '').'</h3>',
                'p' => '<p>'.$this->inline((string) ($block['text'] ?? '')).'</p>',
                'ul' => '<ul>'.collect($block['items'] ?? [])->map(fn ($item) => '<li>'.$this->inline((string) $item).'</li>')->implode('').'</ul>',
                'ol' => '<ol>'.collect($block['items'] ?? [])->map(fn ($item) => '<li>'.$this->inline((string) $item).'</li>')->implode('').'</ol>',
                'callout' => '<aside><p><strong>'.e($block['title'] ?? '').'</strong></p><p>'.$this->inline((string) ($block['text'] ?? '')).'</p></aside>',
                'faq' => '<section><h2>'.e($block['title'] ?? $faqHeading).'</h2><dl>'.collect($block['items'] ?? [])->map(fn ($item) => '<dt>'.e($item['q'] ?? '').'</dt><dd>'.$this->inline((string) ($item['a'] ?? '')).'</dd>')->implode('').'</dl></section>',
                default => '',
            };
        }

        return $html;
    }

    private function inline(string $text): string
    {
        $escaped = e($text);
        $escaped = (string) preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $escaped);
        $escaped = (string) preg_replace('/\+\+(.+?)\+\+/', '<u>$1</u>', $escaped);
        $escaped = (string) preg_replace('/\*(.+?)\*/', '<em>$1</em>', $escaped);

        return (string) preg_replace_callback(
            '/\[([^\]]+)\]\((\/[^)\s]+|https?:\/\/[^)\s]+)\)/',
            function (array $match) {
                return '<a href="'.e($match[2]).'">'.$match[1].'</a>';
            },
            $escaped
        );
    }

    private function replaceTitle(string $html, string $title): string
    {
        return (string) preg_replace('/<title>.*?<\/title>/s', '<title>'.e($title).'</title>', $html, 1);
    }

    private function replaceMeta(string $html, string $name, string $content, bool $property = false): string
    {
        $attribute = $property ? 'property' : 'name';
        $pattern = '/<meta '.$attribute.'="'.preg_quote($name, '/').'" content="[^"]*">/';
        $tag = '<meta '.$attribute.'="'.e($name).'" content="'.e($content).'">';

        if (preg_match($pattern, $html)) {
            return (string) preg_replace($pattern, $tag, $html, 1);
        }

        return str_replace('</head>', '    '.$tag."\n    </head>", $html);
    }

    private function replaceLink(string $html, string $rel, string $href): string
    {
        $pattern = '/<link rel="'.preg_quote($rel, '/').'" href="[^"]*">/';
        $tag = '<link rel="'.e($rel).'" href="'.e($href).'">';

        if (preg_match($pattern, $html)) {
            return (string) preg_replace($pattern, $tag, $html, 1);
        }

        return str_replace('</head>', '    '.$tag."\n    </head>", $html);
    }

    private function localeUrl(string $path, string $locale): string
    {
        $url = self::BASE_URL.($path === '/' ? '/' : $path);
        if ($locale === 'en') {
            $url .= (str_contains($url, '?') ? '&' : '?').'lang=en';
        }

        return $url;
    }

    private function replaceHreflang(string $html, string $path): string
    {
        $pl = $this->localeUrl($path, 'pl');
        $en = $this->localeUrl($path, 'en');
        $html = (string) preg_replace('/<link rel="alternate" hreflang="pl" href="[^"]*">/', '<link rel="alternate" hreflang="pl" href="'.e($pl).'">', $html, 1);
        $html = (string) preg_replace('/<link rel="alternate" hreflang="en" href="[^"]*">/', '<link rel="alternate" hreflang="en" href="'.e($en).'">', $html, 1);
        $html = (string) preg_replace('/<link rel="alternate" hreflang="x-default" href="[^"]*">/', '<link rel="alternate" hreflang="x-default" href="'.e($pl).'">', $html, 1);

        return $html;
    }

    private function replaceJsonLd(string $html, array $data): string
    {
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        $replacement = '<script type="application/ld+json">'."\n    ".$json."\n    ".'</script>';

        return (string) preg_replace(
            '/<script type="application\/ld\+json">.*?<\/script>/s',
            $replacement,
            $html,
            1
        );
    }

    private function replaceNoscript(string $html, string $inner): string
    {
        return (string) preg_replace('/<noscript>.*?<\/noscript>/s', '<noscript>'.$inner.'</noscript>', $html, 1);
    }
}
