<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Services\Content\ArticleRepository;
use App\Services\Content\SitemapWriter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_does_not_publish_until_explicitly_requested(): void
    {
        $article = Article::create([
            'slug' => 'review-test', 'category' => 'business', 'status' => 'draft',
            'source' => 'generated', 'published_at' => '2026-01-01',
            'pl' => ['title' => 'Szkic'], 'en' => ['title' => 'Draft'],
        ]);
        $this->assertNull(app(ArticleRepository::class)->find($article->slug));
        $this->artisan('articles:review', ['slug' => $article->slug])->assertSuccessful();
        $this->assertSame('draft', $article->fresh()->status);
        $this->mock(SitemapWriter::class)->shouldReceive('write')->once()->andReturn('sitemap.xml');
        $this->artisan('articles:review', ['slug' => $article->slug, '--publish' => true])->assertSuccessful();
        $this->assertSame('published', $article->fresh()->status);
        $this->assertNotNull(app(ArticleRepository::class)->find($article->slug));
    }
}
