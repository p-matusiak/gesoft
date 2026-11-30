<article style="max-width: 1280px; margin: 0 auto; padding: 24px; font-family: sans-serif; color: #1a1a1a; line-height: 1.6;">
    @include('seo.partials.nav')
    <nav>
        <a href="https://gesoft.pl/aplikacje">Nasze oprogramowanie</a>
        /
        {{ $app['name'] }}
    </nav>
    <h1>{{ $app['name'] }}</h1>
    @if (! $catalog->assetExists($app['icon']))
        <p>Brak pliku: {{ $app['iconMissing'] }}</p>
    @else
        <img src="https://gesoft.pl{{ $app['icon'] }}" alt="Ikona {{ $app['name'] }}" width="80" height="80">
    @endif
    <p>{{ $app['tagline'] }}</p>
    <p>Producent / wydawca: {{ $app['publisherName'] }}</p>
    <p>Platforma: {{ $app['platform'] }}</p>
    <p>{{ $app['platformNote'] }}</p>

    @if (!empty($app['appUrl']))
        <p><a href="{{ $app['appUrl'] }}">{{ $app['appUrlLabel'] ?? 'Otwórz '.$app['name'] }}</a></p>
    @endif
    @if (!empty($app['playUrl']))
        <p><a href="{{ $app['playUrl'] }}">Pobierz z Google Play</a></p>
    @endif
    <h2>O aplikacji</h2>
    @foreach ($app['about'] as $paragraph)
        <p>{{ $paragraph }}</p>
    @endforeach

    <h2>Najważniejsze funkcje</h2>
    @foreach ($app['features'] as $feature)
        <h3>{{ $feature['title'] }}</h3>
        <p>{{ $feature['text'] }}</p>
    @endforeach

    <h2>Jak działa aplikacja?</h2>
    <ol>
        @foreach ($app['steps'] as $step)
            <li>{{ $step }}</li>
        @endforeach
    </ol>
    <p>{{ $app['result'] }}</p>

    @if (!empty($app['screenshots']))
    <h2>Zobacz aplikację</h2>
    @foreach ($app['screenshots'] as $shot)
        <figure>
            @if ($catalog->assetExists($shot['src']))
                <img src="https://gesoft.pl{{ $shot['src'] }}" alt="{{ $shot['alt'] }}">
            @else
                <p>Brak pliku: {{ $shot['missing'] }}</p>
            @endif
            <figcaption>{{ $shot['caption'] }}</figcaption>
        </figure>
    @endforeach
    @endif

    <h2>Informacje administracyjne</h2>
    <p>Właścicielem i producentem aplikacji jest:</p>
    <p>{{ $app['publisherName'] }}</p>
    <p>NIP: {{ $app['nip'] }}</p>
    <p>E-mail: <a href="mailto:{{ $app['email'] }}">{{ $app['email'] }}</a></p>
    <p>Strona: <a href="{{ $app['website'] }}">{{ $app['website'] }}</a></p>

    <h2>Dokumenty i informacje</h2>
    <ul>
        <li><a href="{{ $app['privacyUrl'] ?? 'https://gesoft.pl/aplikacje/'.$app['slug'].'/polityka-prywatnosci' }}">Polityka prywatności</a></li>
        <li><a href="{{ $app['termsUrl'] ?? 'https://gesoft.pl/aplikacje/'.$app['slug'].'/regulamin' }}">Regulamin</a></li>
        <li><a href="mailto:{{ $app['email'] }}">Kontakt z producentem</a></li>
        <li><a href="{{ $app['website'] }}">Strona główna GESOFT</a></li>
    </ul>

    <h2>Kontakt</h2>
    <p>W sprawie aplikacji napisz do producenta:</p>
    <p>{{ $app['publisherName'] }}</p>
    <p>E-mail: <a href="mailto:{{ $app['email'] }}">{{ $app['email'] }}</a></p>
</article>
