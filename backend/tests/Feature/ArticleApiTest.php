<?php

namespace Tests\Feature;

use Tests\TestCase;

class ArticleApiTest extends TestCase
{
    public function test_article_api_is_removed(): void
    {
        $this->getJson('/api/articles')->assertNotFound();
        $this->getJson('/api/articles/program-dla-piekarni')->assertNotFound();
    }
}
