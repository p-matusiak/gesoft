<?php

namespace App\Services\Ai;

use App\Models\Article;
use App\Services\Content\SitemapWriter;
use Illuminate\Support\Str;

class ArticleGenerator
{
    public const MIN_CHARS = 12000;

    public const MIN_CHARS_EN = 8000;

    /** @var list<array{key:string,label:string,scope:string,projects:list<string>}> */
    public const TOPICS = [
        ['key' => 'ai-business', 'label' => 'sztuczna inteligencja w aplikacjach biznesowych', 'scope' => 'korzyści, ograniczenia, jakość danych, nadzór człowieka i koszty wdrożenia', 'projects' => ['crm', 'monitoring']],
        ['key' => 'cybersecurity', 'label' => 'bezpieczeństwo aplikacji webowych', 'scope' => 'model zagrożeń, kontrola dostępu, aktualizacje, kopie zapasowe i reakcja na incydenty', 'projects' => ['monitoring', 'crm']],
        ['key' => 'cloud', 'label' => 'chmura obliczeniowa a własna infrastruktura', 'scope' => 'skalowanie, koszty, niezawodność, zależność od dostawcy i dobór architektury', 'projects' => ['monitoring', 'crm']],
        ['key' => 'api-integration', 'label' => 'integracje API między systemami', 'scope' => 'spójność danych, odporność na błędy, kolejki, idempotencja i monitoring', 'projects' => ['invoicing', 'crm']],
        ['key' => 'technical-debt', 'label' => 'dług technologiczny w rozwijanym oprogramowaniu', 'scope' => 'źródła długu, koszt biznesowy, priorytety modernizacji i bezpieczna ewolucja systemu', 'projects' => ['crm', 'monitoring']],
        ['key' => 'software-testing', 'label' => 'automatyczne testowanie oprogramowania', 'scope' => 'testy jednostkowe, integracyjne i end-to-end, koszt utrzymania oraz wpływ na tempo zmian', 'projects' => ['crm', 'monitoring']],
        ['key' => 'web-performance', 'label' => 'wydajność aplikacji internetowych', 'scope' => 'czas odpowiedzi, bazy danych, pamięć podręczna, obserwowalność i doświadczenie użytkownika', 'projects' => ['monitoring', 'crm']],
        ['key' => 'data-privacy', 'label' => 'prywatność danych w projektowaniu systemów IT', 'scope' => 'minimalizacja danych, retencja, uprawnienia, audyt i privacy by design', 'projects' => ['crm', 'monitoring']],
        ['key' => 'open-source', 'label' => 'open source w oprogramowaniu dla firm', 'scope' => 'bezpieczeństwo łańcucha dostaw, licencje, utrzymanie i zależność od społeczności', 'projects' => ['crm', 'monitoring']],
        ['key' => 'mobile-vs-web', 'label' => 'aplikacja mobilna czy responsywna aplikacja webowa', 'scope' => 'dostęp offline, funkcje urządzenia, dystrybucja, koszty oraz potrzeby użytkowników', 'projects' => ['fieldService', 'crm']],
        ['key' => 'microservices', 'label' => 'mikroserwisy a architektura monolityczna', 'scope' => 'złożoność operacyjna, skalowanie zespołu, granice domen i koszt infrastruktury', 'projects' => ['monitoring', 'crm']],
        ['key' => 'accessibility', 'label' => 'dostępność cyfrowa aplikacji i stron', 'scope' => 'projektowanie interfejsu, klawiatura, czytniki ekranu, testowanie i korzyści dla wszystkich użytkowników', 'projects' => ['crm', 'schoollms']],
    ];

    public function __construct(
        private GrokClient $grok,
        private SitemapWriter $sitemap
    ) {
    }

    public function generate(?string $topicKey = null): Article
    {
        if (Article::query()->count() === 0) {
            throw new \RuntimeException('Baza artykułów jest pusta. Najpierw: php artisan articles:import-static');
        }

        $topic = $this->pickTopic($topicKey);
        $catalog = $this->catalog();
        $subject = $this->subjectBrief($topic);
        $plan = $this->planArticle($topic, $subject, $catalog);

        $slug = $this->uniqueSlug((string) ($plan['slug'] ?? Str::slug($plan['pl_title'] ?? $topic['key'])));
        $relatedSlugs = $this->pickRelatedSlugs($plan['related_slugs'] ?? [], $catalog, $slug);

        $plContent = [];
        $plContent = array_merge($plContent, $this->introBlocks($plan, $subject, $relatedSlugs));
        $plContent = array_merge($plContent, $this->storyBlocks($plan, $subject, $relatedSlugs));

        foreach ($plan['sections'] as $index => $section) {
            $plContent = array_merge($plContent, $this->sectionBlocks($plan, $section, $index + 1, count($plan['sections']), $subject, $relatedSlugs, $catalog, $plContent));
        }

        $plContent[] = $this->ctaBlock($plan);

        $pl = [
            'title' => $plan['pl_title'],
            'excerpt' => $plan['pl_excerpt'],
            'seoTitle' => $plan['pl_seo_title'],
            'seoDescription' => $plan['pl_seo_description'],
            'keywords' => $plan['pl_keywords'],
            'content' => $plContent,
        ];

        $pl['content'] = $this->editLocaleContent($pl['content'], $plan, 'pl');
        $chars = Article::bodyCharacterCount($pl);

        if ($chars < self::MIN_CHARS) {
            $extra = $this->expansionBlocks($plan, $subject, $relatedSlugs, $chars);
            $extra = $this->editLocaleContent($extra, $plan, 'pl');
            $pl['content'] = $this->insertBeforeCta($pl['content'], $extra);
            $chars = Article::bodyCharacterCount($pl);
        }

        if ($chars < self::MIN_CHARS) {
            throw new \RuntimeException("Artykuł ma {$chars} znaków (wymagane ".self::MIN_CHARS.'). Nie zapisuję.');
        }

        $pl['content'] = $this->clarifyPolish($pl['content'], $plan);
        $pl['content'] = $this->verifyAndFixPolish($pl['content'], $plan);
        $pl['content'] = $this->editWholeArticle($pl['content'], $plan, 'pl');
        $chars = Article::bodyCharacterCount($pl);
        if ($chars < self::MIN_CHARS) {
            throw new \RuntimeException('Artykuł PL po redakcji jest za krótki. Wymaga merytorycznego rozwinięcia.');
        }
        $this->assertImportantTermsAreBold($pl['content'], 'PL');

        $en = $this->englishLocale($plan, $pl, $subject);
        $en['content'] = $this->editLocaleContent($en['content'], $plan, 'en');
        $en['content'] = $this->editWholeArticle($en['content'], $plan, 'en');
        if (Article::bodyCharacterCount($en) < self::MIN_CHARS_EN) {
            throw new \RuntimeException('Artykuł EN po redakcji jest za krótki.');
        }
        $this->assertImportantTermsAreBold($en['content'], 'EN');

        $article = Article::query()->create([
            'slug' => $slug,
            'category' => $plan['category'] ?? 'business',
            'status' => 'draft',
            'source' => 'generated',
            'topic_key' => $topic['key'],
            'published_at' => now('Europe/Warsaw')->toDateString(),
            'read_time' => max(8, (int) ceil($chars / 1500)),
            'related_projects' => $topic['projects'],
            'related_slugs' => $relatedSlugs,
            'pl' => $pl,
            'en' => $en,
            'news_url' => null,
            'news_title' => null,
            'chars_pl' => Article::bodyCharacterCount($pl),
            'generated_at' => now(),
        ]);

        $this->sitemap->write();

        return $article;
    }

    private function pickTopic(?string $topicKey): array
    {
        if ($topicKey) {
            foreach (self::TOPICS as $topic) {
                if ($topic['key'] === $topicKey) {
                    return $topic;
                }
            }
            throw new \InvalidArgumentException('Nieznany temat: '.$topicKey);
        }

        $recent = Article::query()
            ->where('source', 'generated')
            ->orderByDesc('id')
            ->limit(8)
            ->pluck('topic_key')
            ->all();

        $available = array_values(array_filter(
            self::TOPICS,
            fn (array $topic) => ! in_array($topic['key'], $recent, true)
        ));
        $pool = $available ?: self::TOPICS;

        return $pool[array_rand($pool)];
    }

    private function catalog(): array
    {
        return Article::query()
            ->published()
            ->orderByDesc('published_at')
            ->get(['slug', 'category', 'pl'])
            ->map(fn (Article $article) => [
                'slug' => $article->slug,
                'category' => $article->category,
                'title' => $article->pl['title'] ?? $article->slug,
            ])
            ->all();
    }

    private function subjectBrief(array $topic): array
    {
        return [
            'headline' => $topic['label'],
            'summary' => $topic['scope'],
            'audience' => 'właściciele firm, osoby odpowiedzialne za technologię i zespoły tworzące oprogramowanie',
            'business_pain' => 'podjęcie rozsądnej decyzji technologicznej bez ulegania modzie ani pozornym oszczędnościom',
            'thesis' => 'Technologia daje wartość dopiero wtedy, gdy jej wybór wynika z problemu, ograniczeń i mierzalnych skutków.',
            'it_angle' => $topic['scope'],
            'legal_status' => 'none',
        ];
    }

    private function planArticle(array $topic, array $subject, array $catalog): array
    {
        $catalogText = collect($catalog)->take(40)->map(fn ($row) => $row['slug'].' — '.$row['title'])->implode("\n");

        $plan = $this->grok->json(
            <<<PROMPT
Zaplanuj rozprawkę ekspercką po polsku dla GESOFT.pl. Tekst nie może opierać się na bieżącym newsie.
Wylosowany temat IT: {$topic['label']}
Zakres: {$subject['summary']}
Odbiorca: {$subject['audience']}
Problem decyzyjny: {$subject['business_pain']}
Teza wyjściowa: {$subject['thesis']}

Zasady:
- Forma rozprawki: jasna teza, argumenty za, kontrargumenty i odpowiedź na nie, przykłady, wnioski. 6-9 nagłówków h2.
- Każdy rozdział ma rozwijać inny aspekt techniczny, organizacyjny, ekonomiczny albo związany z użytkownikiem.
- Struktura: wprowadzenie problemu → argumenty → jeden wymyślony przykład firmy (nie klient) → kontrargumenty i ograniczenia → kryteria decyzji → wyważony wniosek.
- example_story: typ firmy, skala zaokrąglona, sytuacja, zator, it_help. Bez nazwisk, godzin z minutami i udawanych case studies.
- introduce_gesoft=true TYLKO w sekcji zbierającej wątki. W wątkach pisz o usłudze IT bez marki GESOFT.
- Uczciwie: Excel / SaaS / integracja / własne. Nie palimy działającego systemu.
- Nie zmyślaj liczb, badań ani źródeł. Nie dodawaj odniesień do aktualnych wydarzeń.
- W każdym rozdziale pogrub 1-3 naprawdę ważne pojęcia zapisem **pojęcie**. Nie pogrubiaj całych zdań i nie używaj pogrubień jako ozdoby.
- category: business, security albo laravel — zależnie od tematu.
- related_slugs: 3-5 istniejących slugów z katalogu.
- seo_phrase: naturalna fraza; nie twórz sekcji pod słowo kluczowe.
- Ton: reporter jak bielsko.info — rzeczowy tytuł, krótki lead, trzecia osoba. Nie „Wy” w każdym zdaniu.

Katalog wewnętrznych artykułów (slug — tytuł):
{$catalogText}

JSON:
{
  "slug": "program-dla-...-bez-polskich-znakow",
  "category": "industry",
  "seo_phrase": "",
  "pl_title": "",
  "pl_excerpt": "",
  "pl_seo_title": "max 70 znaków | GESOFT",
  "pl_seo_description": "max 155 znaków",
  "pl_keywords": "fraza1, fraza2",
  "en_title": "",
  "en_excerpt": "",
  "en_seo_title": "",
  "en_seo_description": "",
  "en_keywords": "",
  "related_slugs": ["slug"],
  "gesoft_services": ["dedykowana aplikacja webowa"],
  "example_story": {
    "firm": "typ firmy z branży, bez nazwy własnej",
    "scale": "np. kilkanaście aut / kilkadziesiąt lokali",
    "situation": "co się dzieje w pracy",
    "snag": "gdzie się zacina",
    "it_help": "jak usługa IT pomaga w tej historii"
  },
  "sections": [
    {"h2": "", "thread": "kadry|koszty|klienci|teren|dokumenty|sezon", "reader_question": "", "goal": "", "it_help": "jak usługa IT pomaga w tym wątku", "introduce_gesoft": false, "must_include": ["fakt"]}
  ]
}
PROMPT
        );

        if (empty($plan['sections']) || count($plan['sections']) < 6) {
            throw new \RuntimeException('Plan artykułu ma za mało sekcji.');
        }

        $plan['pl_title'] = $plan['pl_title'] ?? ucfirst($topic['label']);
        $plan['example_story'] = is_array($plan['example_story'] ?? null) ? $plan['example_story'] : [];
        $plan['thesis'] = $plan['thesis'] ?? $subject['thesis'];
        $plan['pl_excerpt'] = $plan['pl_excerpt'] ?? $subject['business_pain'];
        $plan['pl_seo_title'] = $plan['pl_seo_title'] ?? ($plan['pl_title'].' | GESOFT');
        $plan['pl_seo_description'] = $plan['pl_seo_description'] ?? $plan['pl_excerpt'];
        $plan['pl_keywords'] = $plan['pl_keywords'] ?? $plan['seo_phrase'];
        $plan['category'] = in_array($plan['category'] ?? '', ['business', 'laravel', 'security'], true)
            ? $plan['category']
            : 'business';

        return $plan;
    }

    private function introBlocks(array $plan, array $subject, array $relatedSlugs): array
    {
        $phrase = $plan['seo_phrase'] ?? $plan['pl_title'];
        $linkList = $this->linkHint($relatedSlugs);

        $style = $this->styleInstructions();
        $audience = $subject['audience'] ?? '';
        $thesis = $plan['thesis'] ?? ($subject['thesis'] ?? '');
        $data = $this->grok->json(
            <<<PROMPT
Napisz krótkie wprowadzenie do artykułu w blokach p. Zacznij od konkretnego problemu i stanowiska autora. Nie zapowiadaj spisu treści. Liczbę akapitów dobierz do treści.
To nie jest reklama. Nie dodawaj oferty GESOFT we wstępie. Nazwę technologii podaj, jeśli jest tematem artykułu. Trzecia osoba.
Tytuł: {$plan['pl_title']}
Odbiorca: {$audience}
Teza: {$thesis}
Fraza SEO: {$phrase} — pogrub raz, jeśli brzmi naturalnie.
Zakres tematu: {$subject['headline']}. {$subject['summary']}
Linki wewnętrzne tylko gdy pogłębiają temat: {$linkList}
Markup: **fraza**, *niuans*, ++data/obowiązek++, [tekst](https://...) i [tekst](/artykuly/slug).
Nie odwołuj się do newsów ani bieżących wydarzeń. Pogrub 1-2 najważniejsze pojęcia składnią **pojęcie**.
{$style}
JSON: {"blocks":[{"type":"p","text":"..."}]}
PROMPT
        );

        return $this->normalizeBlocks($data['blocks'] ?? []);
    }

    private function storyBlocks(array $plan, array $subject, array $relatedSlugs): array
    {
        $story = $plan['example_story'] ?? [];
        $firm = $story['firm'] ?? 'firma rozwijająca własny system';
        $scale = $story['scale'] ?? '';
        $situation = $story['situation'] ?? ($subject['business_pain'] ?? '');
        $snag = $story['snag'] ?? '';
        $itHelp = $story['it_help'] ?? ($subject['it_angle'] ?? '');
        $style = $this->styleInstructions();
        $linkList = $this->linkHint($relatedSlugs);

        $data = $this->grok->json(
            <<<PROMPT
Napisz JEDEN rozdział-przykład (h2 + 4-7 krótkich akapitów p). To wymyślona historyjka, nie klient GESOFT.
Na początku daj znać, że to przykład albo typowa sytuacja. Bez nazwisk, bez godziny z minutami, bez udawanego reportażu.
Firma: {$firm}
Skala: {$scale}
Sytuacja: {$situation}
Zator: {$snag}
Jak pomaga IT: {$itHelp}
Temat rozprawki: {$subject['headline']}. Nie odwołuj się do newsów. Pogrub ważne terminy techniczne, ale nie całe zdania.
Linki tylko gdy pasują: {$linkList}
Rytm: jak wygląda praca → gdzie się zacina → skutek → jak w TEJ historii pomaga usługa IT (jedna-dwie funkcje). Nie wspominaj marki GESOFT. Trzecia osoba, polszczyzna gazetowa.
{$style}
JSON: {"blocks":[{"type":"h2","text":"..."},{"type":"p","text":"..."}]}
PROMPT
        );

        $blocks = $this->normalizeBlocks($data['blocks'] ?? []);
        if (! $blocks) {
            $blocks = [
                ['type' => 'h2', 'text' => 'Przykład: jak to wygląda w firmie'],
                ['type' => 'p', 'text' => 'Wyobraźmy sobie '.$firm.($scale !== '' ? ' ('.$scale.')' : '').'. '.$situation.' '.$snag],
                ['type' => 'p', 'text' => $itHelp !== '' ? $itHelp : 'W takiej sytuacji pomaga wspólna lista statusów zamiast kilku zeszytów i komunikatorów.'],
            ];
        }
        if (($blocks[0]['type'] ?? '') !== 'h2') {
            array_unshift($blocks, ['type' => 'h2', 'text' => 'Przykład: jak to wygląda w firmie']);
        }

        return $blocks;
    }

    private function sectionBlocks(array $plan, array $section, int $n, int $total, array $subject, array $relatedSlugs, array $catalog, array $previousBlocks = []): array
    {
        $previousText = json_encode($previousBlocks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $phrase = $plan['seo_phrase'] ?? $plan['pl_title'];
        $h2 = $section['h2'] ?? ('Rozdział '.$n);
        $goal = $section['goal'] ?? '';
        $must = implode('; ', $section['must_include'] ?? []);
        $linkList = $this->linkHint($relatedSlugs);

        $style = $this->styleInstructions();
        $mentionGesoft = ! empty($section['introduce_gesoft']);
        $thread = $section['thread'] ?? '';
        $itHelp = $section['it_help'] ?? '';
        $services = implode(', ', $plan['gesoft_services'] ?? []);
        $gesoftRule = $mentionGesoft
            ? 'To jest sekcja zbierająca wcześniejsze wątki. Pokaż, jak jedna usługa IT może je spiąć. GESOFT przedstaw jako firmę, która może takie rozwiązanie zaprojektować i wykonać. Laravel/Vue/Android tylko jeśli technologia ma znaczenie. Uczciwie: Excel / SaaS / integracja / dedykowane.'
            : 'Nie dodawaj oferty ani marki GESOFT. Rozwiń wątek: '.$thread.'. Dobierz tok wyjaśnienia do pytania czytelnika. Możesz wyjaśnić mechanizm, ograniczenie, koszt lub kryterium decyzji. Nie kończ każdego rozdziału propozycją aplikacji. Technologię omawiaj wtedy, gdy wynika z tematu.';
        $question = $section['reader_question'] ?? '';
        $story = $plan['example_story'] ?? [];
        $storyHint = trim(($story['firm'] ?? '').' '.($story['scale'] ?? '').' '.($story['situation'] ?? ''));
        $data = $this->grok->json(
            <<<PROMPT
Napisz rozdział {$n}/{$total} artykułu eksperckiego (nie reklamy).
Dotychczasowy tekst — kontekst, nie treść do powtórzenia: {$previousText}
Rozwiń nową myśl. Nie przedstawiaj ponownie firmy z przykładu ani definicji już wyjaśnionych.
h2: {$h2}
Wątek: {$thread}
Pytanie czytelnika: {$question}
Cel: {$goal}
Jak IT pomaga w tym wątku: {$itHelp}
Musi zawierać: {$must}
Przykład firmy z artykułu (wymyślony, nie klient): {$storyHint}
Wolno wrócić do tej samej firmy. Nie wymyślaj nowej historyjki ani nazwisk.
Fraza SEO: {$phrase} — tylko gdy brzmi naturalnie, nie wbijaj w każdy akapit.
Temat: {$subject['headline']}. Zakres: {$subject['summary']}. Bez newsów i bieżących wydarzeń.
Linki wewnętrzne gdy naprawdę pasują: {$linkList}
{$gesoftRule}
Najpierw block h2, potem tyle akapitów, ile wymaga wyjaśnienie wątku. Nie wyrównuj długości rozdziałów. Zbuduj argument, uzasadnij go i pokaż ograniczenie albo praktyczny skutek. Pogrub 1-3 ważne terminy składnią **termin**. Lista tylko gdy wyliczenie naprawdę jej wymaga.
Jeśli wracasz do przykładu, napisz „w takiej firmie” / „w tym przykładzie”. Bez nowych scenek.
Markup: **pogrubienie**, *kursywa*, ++daty++, linki markdown.
Trzecia osoba. Fakt, potem skutek. Nie kończ wezwaniem do kontaktu. Nie streszczaj rozdziału. Nie zapowiadaj następnego.
{$style}
JSON: {"blocks":[{"type":"h2","text":"..."},{"type":"p","text":"..."}]}
Dozwolone type: h2, h3, p, ul, ol.
PROMPT
        );

        $blocks = $this->normalizeBlocks($data['blocks'] ?? []);
        if (! $blocks) {
            $blocks = [
                ['type' => 'h2', 'text' => $h2],
                ['type' => 'p', 'text' => $goal.' **'.$phrase.'**.'],
            ];
        }
        if (($blocks[0]['type'] ?? '') !== 'h2') {
            array_unshift($blocks, ['type' => 'h2', 'text' => $h2]);
        }

        return $blocks;
    }

    private function ctaBlock(array $plan): array
    {
        $title = $plan['pl_title'];
        $data = $this->grok->json(<<<PROMPT
Napisz jedno krótkie, spokojne zakończenie kontaktowe do artykułu: {$title}.
Odnieś się do decyzji omawianej w tym temacie. Powiedz, jakie informacje czytelnik może przesłać, żeby omówić swój problem.
Nie obiecuj efektów, terminów ani wyceny. Nie streszczaj artykułu. Nie używaj sloganu ani gotowego zdania o „obecnym obiegu danych”.
Maksymalnie dwa zdania. Jeden link [kontakt](/kontakt). JSON: {"blocks":[{"type":"callout","title":"...","text":"..."}]}
PROMPT);
        $blocks = $this->normalizeBlocks($data['blocks'] ?? []);
        if (count($blocks) !== 1 || $blocks[0]['type'] !== 'callout' || ! str_contains($blocks[0]['text'], '](/kontakt)')) {
            throw new \RuntimeException('Nie udało się przygotować zakończenia artykułu.');
        }

        return $blocks[0];
    }

    private function expansionBlocks(array $plan, array $subject, array $relatedSlugs, int $current): array
    {
        $need = self::MIN_CHARS - $current;
        $phrase = $plan['seo_phrase'] ?? $plan['pl_title'];
        $linkList = $this->linkHint($relatedSlugs);
        $style = $this->styleInstructions();
        $data = $this->grok->json(
            <<<PROMPT
Artykuł ma {$current} znaków, do minimalnej długości brakuje ok. {$need}. Sama długość nie oznacza pokrycia tematu. Dopisz 1 h2 o problemie operacyjnym i 3-5 akapitów p. Nie parafrazuj wstępu. Nie wspominaj GESOFT, chyba że to jedyny sposób nazwać dostawcę — lepiej opisać proces.
Temat: {$plan['pl_title']}
Fraza: {$phrase} — nie wbijaj.
Wylosowany temat IT: {$subject['headline']}. Nie odwołuj się do newsów. Rozwiń dodatkowy argument albo kontrargument i pogrub ważne terminy.
Linki gdy pasują: {$linkList}
Pogłęb: konkretny proces w firmie, pola dokumentów, decyzja Excel vs SaaS vs integracja. Przykład jako „przykładowo…”, bez fikcyjnej scenki z godziną.
{$style}
JSON: {"blocks":[...]}
PROMPT
        );

        return $this->normalizeBlocks($data['blocks'] ?? []);
    }

    private function englishLocale(array $plan, array $pl, array $subject): array
    {
        $titles = $this->grok->json(
            <<<PROMPT
Translate to professional British English (not marketing fluff). Keep meaning.
JSON:
{
  "title": "...",
  "excerpt": "...",
  "seoTitle": "...",
  "seoDescription": "...",
  "keywords": "..."
}
PL title: {$pl['title']}
excerpt: {$pl['excerpt']}
seoTitle: {$pl['seoTitle']}
seoDescription: {$pl['seoDescription']}
keywords: {$pl['keywords']}
PROMPT
        );

        $enContent = [];
        $chunk = [];
        foreach ($pl['content'] as $block) {
            $chunk[] = $block;
            if (count($chunk) >= 8 || ($block['type'] ?? '') === 'faq') {
                $enContent = array_merge($enContent, $this->translateBlocks($chunk, $subject));
                $chunk = [];
            }
        }
        if ($chunk) {
            $enContent = array_merge($enContent, $this->translateBlocks($chunk, $subject));
        }

        return [
            'title' => $titles['title'] ?? ($plan['en_title'] ?? $pl['title']),
            'excerpt' => $titles['excerpt'] ?? ($plan['en_excerpt'] ?? $pl['excerpt']),
            'seoTitle' => $titles['seoTitle'] ?? ($plan['en_seo_title'] ?? $pl['seoTitle']),
            'seoDescription' => $titles['seoDescription'] ?? ($plan['en_seo_description'] ?? $pl['seoDescription']),
            'keywords' => $titles['keywords'] ?? ($plan['en_keywords'] ?? $pl['keywords']),
            'content' => $enContent,
        ];
    }

    private function translateBlocks(array $blocks, array $subject): array
    {
        $payload = json_encode($blocks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $data = $this->grok->json(
            <<<PROMPT
Translate these expert-article blocks to professional British English. Keep types, keep markdown ** * ++ and [text](/path) and https links. Keep /kontakt. Do not drop blocks.
Do not turn this into marketing copy. Do not calque slogans. Avoid “This isn’t X. It’s Y.”, “Here’s the thing”, and LinkedIn closers. Vary sentence length. Keep GESOFT only where it already appears.
Essay topic: {$subject['headline']}. Preserve every meaningful **bold term**.
JSON: {"blocks":[...]}
Input: {$payload}
PROMPT
        );

        $out = $this->normalizeBlocks($data['blocks'] ?? []);

        if (! $out || ! $this->sameBlockShape($blocks, $out)) {
            throw new \RuntimeException('Niepełne tłumaczenie artykułu.');
        }
        return $out;
    }

    private function editWholeArticle(array $blocks, array $plan, string $locale): array
    {
        $payload = json_encode($blocks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $language = $locale === 'en' ? 'British English' : 'polski';
        $title = $plan['pl_title'] ?? '';
        $data = $this->grok->json(<<<PROMPT
Wykonaj końcową redakcję CAŁEGO artykułu, język: {$language}. Temat: {$title}.
Czytaj sekcje razem. Usuń powtórzone definicje, argumenty i wstępy między rozdziałami.
Możesz scalać i usuwać zbędne akapity. Zachowaj wszystkie odrębne argumenty, ograniczenia, fakty, liczby, znaczące pogrubienia i adresy linków.
Nie dopisuj faktów ani osobistych doświadczeń autora. Przykład musi nadal być jawnie hipotetyczny.
Nie dodawaj oferty do zakończeń rozdziałów. Zachowaj tylko jedno końcowe CTA z /kontakt.
Zastąp slogany, metafory na siłę, „nie X, tylko Y” i sztywny rytm zwykłym wyjaśnieniem.
Nie wyrównuj akapitów i nie wydłużaj tekstu parafrazami. Nie zmieniaj języka artykułu.
Zwróć sam JSON {"blocks":[...]} z blokami h2, h3, p, ul, ol, callout lub faq.
Tekst: {$payload}
PROMPT);
        $edited = $this->normalizeBlocks($data['blocks'] ?? []);
        if (! $edited) {
            throw new \RuntimeException('Końcowa redakcja zwróciła pusty artykuł.');
        }
        $after = json_encode($edited, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        preg_match_all('/\]\(([^)]+)\)/u', $payload, $originalLinks);
        preg_match_all('/\]\(([^)]+)\)/u', $after, $editedLinks);
        if (array_diff($originalLinks[1], $editedLinks[1]) || array_diff($editedLinks[1], $originalLinks[1])) {
            throw new \RuntimeException('Końcowa redakcja zmieniła adresy linków.');
        }

        return $edited;
    }

    private function insertBeforeCta(array $blocks, array $extra): array
    {
        $ctaIndex = null;
        foreach ($blocks as $i => $block) {
            $type = $block['type'] ?? '';
            if ($type === 'callout' || $type === 'faq') {
                $ctaIndex = $i;
                break;
            }
        }
        if ($ctaIndex === null) {
            return array_merge($blocks, $extra);
        }

        array_splice($blocks, $ctaIndex, 0, $extra);

        return $blocks;
    }

    private function assertImportantTermsAreBold(array $blocks, string $locale): void
    {
        $content = json_encode($blocks, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $boldTerms = preg_match_all('/\*\*[^*\n]+\*\*/u', (string) $content);

        if ($boldTerms < 4) {
            throw new \RuntimeException("Wersja {$locale} ma za mało wyróżnionych ważnych pojęć (wymagane co najmniej 4). Nie zapisuję.");
        }
    }

    private function normalizeBlocks(array $blocks): array
    {
        $out = [];
        foreach ($blocks as $block) {
            if (! is_array($block) || empty($block['type'])) {
                continue;
            }
            $type = $block['type'];
            if (! in_array($type, ['h2', 'h3', 'p', 'ul', 'ol', 'callout', 'faq'], true)) {
                continue;
            }
            if ($type === 'ul' || $type === 'ol') {
                $items = array_values(array_filter($block['items'] ?? [], fn ($item) => is_string($item) && $item !== ''));
                if ($items) {
                    $out[] = ['type' => $type, 'items' => $items];
                }
                continue;
            }
            if ($type === 'callout') {
                $out[] = [
                    'type' => 'callout',
                    'title' => (string) ($block['title'] ?? ''),
                    'text' => (string) ($block['text'] ?? ''),
                ];
                continue;
            }
            if ($type === 'faq') {
                $items = [];
                foreach ($block['items'] ?? [] as $item) {
                    if (! empty($item['q']) && ! empty($item['a'])) {
                        $items[] = ['q' => (string) $item['q'], 'a' => (string) $item['a']];
                    }
                }
                if ($items) {
                    $out[] = ['type' => 'faq', 'items' => $items];
                }
                continue;
            }
            $text = (string) ($block['text'] ?? '');
            if ($text !== '') {
                $out[] = ['type' => $type, 'text' => $text];
            }
        }

        return $out;
    }

    private function pickRelatedSlugs(array $suggested, array $catalog, string $self): array
    {
        $valid = [];
        $known = array_column($catalog, 'slug');
        foreach ($suggested as $slug) {
            if (is_string($slug) && $slug !== $self && in_array($slug, $known, true)) {
                $valid[] = $slug;
            }
        }
        return array_slice($valid, 0, 5);
    }

    private function linkHint(array $slugs): string
    {
        return collect($slugs)->map(fn ($slug) => '/artykuly/'.$slug)->implode(', ');
    }

    private function styleInstructions(): string
    {
        $voice = (string) file_get_contents(resource_path('prompts/article-voice.md'));

        return $voice."\n".<<<'TEXT'
STYL — rzeczowa rozprawka ekspercka, nie copywriting SEO:
- Czytelny tytuł, jasno postawiona teza, logiczne argumenty, kontrargumenty i wyważony wniosek.
- Trzecia osoba: „firma”, „zarządca”, „biuro”, nie „Wy” w każdym zdaniu.
- Fakt, potem skutek: data, liczba, nazwa — potem „oznacza to, że…”.
- Polszczyzna gazetowa, jasna na pierwszy odczyt. Podmiot + orzeczenie. Jedna myśl w zdaniu. Bez kali: „adresować wyzwanie”, „w ramach zapewnienia”, „implementować rozwiązanie”.
- Spójność: kolejny akapit wynika z poprzedniego. Ta sama rzecz — ta sama nazwa. Puste zdania („sytuacja wymaga odpowiedniego podejścia”) — wyciąć.
- Jeśli zwykłe zdanie wystarcza, użyj zwykłego zdania.
- Najpierw problem i kryteria decyzji, potem technologia. Nie odwołuj się do newsów ani bieżących wydarzeń.
- W każdym rozdziale wyróżnij 1–3 ważne pojęcia zapisem **pojęcie**; nigdy nie pogrubiaj całego akapitu.
- Nie schemat „teza – zastrzeżenie – doprecyzowanie”. Nie seryjne „To nie X. To Y.”
- Nie używaj: „W dzisiejszych czasach”, „W dynamicznie zmieniającym się świecie”, „Warto pamiętać, że”, „Kluczowe jest”, „Co istotne”, „Podsumowując”, „warto zauważyć”, „należy podkreślić”.
- Nie lista w każdym rozdziale. Nie pytania retoryczne na otwarcie każdej sekcji.
- Nie powtarzaj frazy SEO. Nie streszczaj rozdziału. Nie zapowiadaj następnego.
- Przykłady jako „przykładowo…”, bez fikcyjnych scenek z godziną.
- Nie wymyślaj dat, kar, statystyk, klientów GESOFT.
- Projekt ustawy zawsze nazwij projektem.
- Jeden wymyślony przykład firmy (jasno jako przykład, nie klient). Potem wątki mogą do niego wracać.
- Dobierz przebieg rozdziału do jego pytania. Nie każdy wątek wymaga propozycji usługi IT ani tego samego schematu problem–rozwiązanie.
- Marka GESOFT i Laravel/Vue/Android tylko gdy ta sekcja ma je wprowadzić.
- Excel / SaaS / integracja mogą wystarczyć.
- Nagłówki informują, jak w prasie: „Jak ograniczyć…”, nie „Co X, a czego Y”.
- Nie naśladuj wcześniejszych wygenerowanych artykułów.
TEXT;
    }

    private function editLocaleContent(array $blocks, array $plan, string $locale): array
    {
        $out = [];
        $chunk = [];
        foreach ($blocks as $block) {
            $chunk[] = $block;
            $flush = count($chunk) >= 8 || ($block['type'] ?? '') === 'faq';
            if ($flush) {
                $out = array_merge($out, $this->editChunk($chunk, $plan, $locale));
                $chunk = [];
            }
        }
        if ($chunk) {
            $out = array_merge($out, $this->editChunk($chunk, $plan, $locale));
        }

        return $out ?: $blocks;
    }

    private function editChunk(array $chunk, array $plan, string $locale): array
    {
        $payload = json_encode($chunk, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $style = $this->styleInstructions();
        $title = $plan['pl_title'] ?? '';
        $lang = $locale === 'en'
            ? 'British English, you/your firm. Do not calque slogans. Do not add a run of “This isn’t X. It’s Y.”'
            : 'rzeczowa polszczyzna ekspercka, trzecia osoba, logiczna argumentacja';

        try {
            $data = $this->grok->json(
                <<<PROMPT
Jesteś doświadczonym polskim redaktorem branżowym. To redakcja szkicu eksperckiego, nie pisanie reklamy od nowa.

Artykuł: {$title}
Język: {$lang}

W głowie (NIE w JSON): usuń powtórzenia, parafrazy, „nie X tylko Y”, punchline'y, reklamę, zbędne GESOFT, puste frazesy, kalę z angielskiego. Każde zdanie musi mieć jasny podmiot i sens przy pierwszym czytaniu. Kolejny akapit ma wynikać z poprzedniego. Ta sama rzecz — ta sama nazwa. Sprawdź, czy przypuszczenie nie udaje faktu.

Popraw bloki na spokojną, poprawną polszczyznę prasową. Zachowaj fakty, daty, nazwy, cytaty, linki markdown, ** * ++, type, liczbę bloków i kolejność. Nie dodawaj faktów. Zdanie zostaje tylko jeśli niesie treść.

Cicha kontrola: nie opisuj, co wyciąłeś.

{$style}

Nie wklejaj audytu ani komentarza redaktora. Zwróć WYŁĄCZNIE te same bloki po redakcji, ta sama liczba, te same type.
JSON: {"blocks":[...]}
Input: {$payload}
PROMPT
            );
        } catch (\Throwable) {
            return $chunk;
        }

        $edited = $this->normalizeBlocks($data['blocks'] ?? []);

        return $this->sameBlockShape($chunk, $edited) ? $edited : $chunk;
    }

    private function groupByHeading(array $blocks): array
    {
        $groups = [];
        $current = [];
        foreach ($blocks as $block) {
            if (($block['type'] ?? '') === 'h2' && $current) {
                $groups[] = $current;
                $current = [];
            }
            $current[] = $block;
        }
        if ($current) {
            $groups[] = $current;
        }

        return $groups;
    }

    private function sameBlockShape(array $original, array $edited): bool
    {
        if (count($edited) !== count($original)) {
            return false;
        }
        foreach ($edited as $i => $block) {
            if (($block['type'] ?? '') !== ($original[$i]['type'] ?? '')) {
                return false;
            }
        }

        return true;
    }

    private function clarifyPolish(array $blocks, array $plan): array
    {
        $out = [];
        foreach ($this->groupByHeading($blocks) as $group) {
            $out = array_merge($out, $this->clarifyPolishChunk($group, $plan));
        }

        return $out ?: $blocks;
    }

    private function verifyAndFixPolish(array $blocks, array $plan): array
    {
        $out = [];
        foreach ($this->groupByHeading($blocks) as $group) {
            $current = $group;
            for ($attempt = 0; $attempt < 2; $attempt++) {
                $check = $this->verifyPolishStyle($current, $plan);
                if ($check['pass']) {
                    break;
                }
                $current = $this->fixPolishStyle($current, $plan, $check['issues']);
            }
            if (! $this->verifyPolishStyle($current, $plan)['pass']) {
                throw new \RuntimeException('Rozdział nie przeszedł redakcji językowej.');
            }
            $out = array_merge($out, $current);
        }

        return $out ?: $blocks;
    }

    private function verifyPolishStyle(array $chunk, array $plan): array
    {
        $payload = json_encode($chunk, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $title = $plan['pl_title'] ?? '';

        try {
            $data = $this->grok->json(
                <<<PROMPT
Oceń styl językowy fragmentu artykułu. Jesteś surowym polskim redaktorem. Nie poprawiaj tekstu — tylko ocena.

Artykuł: {$title}

Zalicz (pass=true) TYLKO gdy:
- każde zdanie da się zrozumieć za pierwszym razem,
- każde ma jasny podmiot i orzeczenie,
- akapity się spajają,
- nie ma kali („adresować wyzwanie”, „w ramach zapewnienia”, „implementować rozwiązanie”, „w kontekście rosnących wyzwań”),
- nie ma pustych frazesów,
- polszczyzna jest poprawna.

Jeśli cokolwiek jest niejasne, niezgrabne albo brzmi jak AI — pass=false i wypisz konkretne usterki po polsku (cytat albo opis).

JSON:
{"pass": true, "issues": ["..."]}
Fragment: {$payload}
PROMPT
            );
        } catch (\Throwable) {
            throw new \RuntimeException('Nie udało się zweryfikować stylu artykułu.');
        }

        $issues = [];
        foreach ($data['issues'] ?? [] as $issue) {
            if (is_string($issue) && $issue !== '') {
                $issues[] = $issue;
            }
        }

        $pass = ($data['pass'] ?? false) === true || ($data['pass'] ?? '') === 'true';
        if ($issues !== [] || ! $pass) {
            return [
                'pass' => false,
                'issues' => $issues ?: ['tekst niejasny albo brzmi jak wygenerowany'],
            ];
        }

        return ['pass' => true, 'issues' => []];
    }

    private function fixPolishStyle(array $chunk, array $plan, array $issues): array
    {
        $payload = json_encode($chunk, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $title = $plan['pl_title'] ?? '';
        $issueText = $issues ? implode("\n- ", $issues) : 'tekst niejasny, brzmi jak wygenerowany';

        try {
            $data = $this->grok->json(
                <<<PROMPT
Fragment nie przeszedł weryfikacji stylu. Popraw tak, by był zrozumiały za pierwszym czytaniem. Prosta, poprawna polszczyzna gazetowa.

Artykuł: {$title}

Usterki:
- {$issueText}

Zasady poprawki:
- jasny podmiot i orzeczenie,
- jedna myśl w zdaniu,
- spójne akapity,
- bez kali i pustych frazesów,
- zachowaj fakty, daty, linki, ** * ++, type, liczbę i kolejność bloków.
- nie dodawaj treści.

JSON: {"blocks":[...]}
Input: {$payload}
PROMPT
            );
        } catch (\Throwable) {
            return $chunk;
        }

        $edited = $this->normalizeBlocks($data['blocks'] ?? []);

        return $this->sameBlockShape($chunk, $edited) ? $edited : $chunk;
    }

    private function clarifyPolishChunk(array $chunk, array $plan): array
    {
        $payload = json_encode($chunk, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $title = $plan['pl_title'] ?? '';

        try {
            $data = $this->grok->json(
                <<<PROMPT
Jesteś polskim redaktorem językowym w gazecie. Nie piszesz od nowa. Poprawiasz jasność i spójność.

Artykuł: {$title}

Dla każdego zdania:
- da się je zrozumieć za pierwszym razem,
- jest podmiot i orzeczenie,
- jedna myśl,
- poprawna polszczyzna (przypadek, rodzaj, przyimek),
- zero kali („adresować wyzwanie”, „w ramach zapewnienia”, „implementować rozwiązanie”).

Dla akapitów:
- następny wynika z poprzedniego,
- ta sama rzecz ma tę samą nazwę,
- wyciąć puste frazesy.

Zachowaj fakty, daty, linki, ** * ++, type, liczbę bloków i kolejność. Nie dodawaj treści.

JSON: {"blocks":[...]} te same type, ta sama liczba.
Input: {$payload}
PROMPT
            );
        } catch (\Throwable) {
            return $chunk;
        }

        $edited = $this->normalizeBlocks($data['blocks'] ?? []);

        return $this->sameBlockShape($chunk, $edited) ? $edited : $chunk;
    }

    private function uniqueSlug(string $slug): string
    {
        $slug = Str::slug($slug);
        if ($slug === '') {
            $slug = 'artykul-'.now('Europe/Warsaw')->format('Ymd-Hi');
        }
        $base = $slug;
        $i = 2;
        while (Article::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
