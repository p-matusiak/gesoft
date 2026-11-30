<article style="max-width: 1280px; margin: 0 auto; padding: 24px; font-family: sans-serif; color: #1a1a1a; line-height: 1.6;">
    @include('seo.partials.nav')
    <nav>
        <a href="https://gesoft.pl/aplikacje">Nasze oprogramowanie</a>
        /
        <a href="https://gesoft.pl/aplikacje/{{ $app['slug'] }}">{{ $app['name'] }}</a>
        /
        {{ $document['title'] }}
    </nav>
    <h1>{{ $document['title'] }}</h1>
    <p>Data dokumentu: {{ $document['date'] }}</p>
    @foreach ($document['sections'] as $section)
        <h2>{{ $section['heading'] }}</h2>
        @foreach ($section['paragraphs'] as $paragraph)
            <p>{!! \App\Services\Content\AppCatalog::linkify($paragraph) !!}</p>
        @endforeach
    @endforeach
    <p><a href="https://gesoft.pl/aplikacje/{{ $app['slug'] }}/polityka-prywatnosci">Polityka prywatności</a></p>
    <p><a href="https://gesoft.pl/aplikacje/{{ $app['slug'] }}/regulamin">Regulamin</a></p>
</article>
