<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\Content\SitemapWriter;
use Illuminate\Console\Command;

class ReviewArticleCommand extends Command
{
    protected $signature = 'articles:review {slug? : Slug szkicu} {--publish : Opublikuj po sprawdzeniu treści i źródeł}';

    protected $description = 'List drafts, show their content or publish an editorially reviewed article';

    public function handle(SitemapWriter $sitemap): int
    {
        $slug = $this->argument('slug');
        if (! $slug) {
            if ($this->option('publish')) {
                $this->error('Podaj slug sprawdzonego artykułu.');
                return self::FAILURE;
            }
            $this->table(['Slug', 'Tytuł PL'], Article::query()->where('status', 'draft')->get()
                ->map(fn (Article $article) => [$article->slug, $article->pl['title'] ?? ''])->all());
            return self::SUCCESS;
        }

        $article = Article::query()->where('slug', $slug)->where('status', 'draft')->first();
        if (! $article) {
            $this->error('Nie znaleziono szkicu.');
            return self::FAILURE;
        }
        if (! $this->option('publish')) {
            $this->line(json_encode($article->toCatalogArray(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), null, 'normal');
            return self::SUCCESS;
        }

        $article->update(['status' => 'published', 'published_at' => now('Europe/Warsaw')->toDateString()]);
        $sitemap->write();
        $this->info('Opublikowano /artykuly/'.$article->slug);
        return self::SUCCESS;
    }
}
