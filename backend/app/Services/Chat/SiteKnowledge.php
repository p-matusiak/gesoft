<?php

namespace App\Services\Chat;

use App\Services\Content\AppCatalog;
use App\Services\Content\ServiceCatalog;
use Illuminate\Support\Str;

class SiteKnowledge
{
    public function __construct(private ServiceCatalog $services, private AppCatalog $apps) {}

    public function prepare(array $messages, string $locale): array
    {
        $question = Str::lower(Str::ascii(end($messages)['content']));
        $services = $this->services->all($locale);
        $apps = $this->apps->all();
        $pages = [
            '/kontakt' => ['title' => $locale === 'en' ? 'Contact and quote' : 'Kontakt i wycena'],
            '/uslugi' => ['title' => $locale === 'en' ? 'Services' : 'Oferta GESOFT'],
            '/portfolio' => ['title' => $locale === 'en' ? 'Project ideas' : 'Inspiracje'],
            '/aplikacje' => ['title' => $locale === 'en' ? 'Our software' : 'Nasze oprogramowanie'],
        ];
        foreach ($services as $page) {
            $pages['/uslugi/'.$page['slug']] = ['title' => $page['navLabel']];
        }
        foreach ($apps as $app) {
            $pages['/aplikacje/'.$app['slug']] = ['title' => $app['name']];
        }
        // Use substantive page sections, not just SEO descriptions. Keep the context small.
        $terms = array_filter(preg_split('/[^a-z0-9]+/', $question), fn ($term) => strlen($term) >= 3);
        $documents = [];
        foreach ($services as $page) {
            $path = '/uslugi/'.$page['slug'];
            $text = $page['navLabel'].'. '.$page['description'];
            foreach ($page['sections'] ?? [] as $section) {
                $text .= "\n".($section['title'] ?? '').': '.($section['text'] ?? implode('; ', $section['items'] ?? []));
            }
            $documents[] = ['path' => $path, 'text' => $text];
        }
        foreach ($apps as $app) {
            $documents[] = ['path' => '/aplikacje/'.$app['slug'], 'text' => $app['name'].': '.$app['summary'].' '.implode(' ', array_column($app['features'] ?? [], 'text'))];
        }
        foreach ($documents as &$document) {
            $search = Str::lower(Str::ascii($document['path'].' '.$document['text']));
            $document['score'] = array_sum(array_map(fn ($term) => str_contains($search, $term) ? 1 : 0, $terms));
        }
        unset($document);
        usort($documents, fn ($a, $b) => $b['score'] <=> $a['score']);
        $context = "GESOFT Paweł Matusiak. Kontakt: biuro@gesoft.pl, telefon +48 517 123 374. Formularz kontaktowy i indywidualna wycena: /kontakt. Portfolio zawiera inspiracje, nie dowody wykonanych wdrożeń.\n";
        $context .= "OFERTA:\n";
        foreach ($services as $service) {
            $context .= $service['navLabel'].': '.$service['description']."\n";
        }
        $context .= "NASZE PRODUKTY:\n";
        foreach ($apps as $app) {
            $context .= $app['name'].': '.$app['summary']."\n";
        }
        foreach (array_slice(array_filter($documents, fn ($document) => $document['score'] > 0), 0, 2) as $document) {
            $context .= $document['path']."\n".mb_substr($document['text'], 0, 1000)."\n";
        }

        return ['pages' => $pages, 'context' => $context];
    }
}
