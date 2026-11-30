<article style="max-width: 1280px; margin: 0 auto; padding: 24px; font-family: sans-serif; color: #1a1a1a; line-height: 1.6;">
    @include('seo.partials.nav')
    <h1>Nasze oprogramowanie</h1>
    <p>Aplikacje GESOFT na Androida. Poznaj ich możliwości i pobierz je z Google Play.</p>
    @foreach ($apps as $app)
        <section>
            <h2>{{ $app['name'] }}</h2>
            <p>{{ $app['summary'] }}</p>
            @if (!empty($app['playUrl']))
                <p><a href="{{ $app['playUrl'] }}">Pobierz z Google Play</a></p>
            @endif
            <p>Platforma: {{ $app['platform'] }}</p>
            @if (! $catalog->assetExists($app['icon']))
                <p>Brak pliku: {{ $app['iconMissing'] }}</p>
            @endif
            <p><a href="https://gesoft.pl/aplikacje/{{ $app['slug'] }}">Zobacz aplikację</a></p>
        </section>
    @endforeach
</article>
