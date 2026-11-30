<article style="max-width:1280px;margin:0 auto;padding:24px;font-family:sans-serif;line-height:1.7;color:#1a1a1a">
    @include('seo.partials.nav', ['locale' => 'pl'])
    <nav><a href="/technologie">Technologie</a> / {{ $guide['label'] ?? 'Laravel' }}</nav>
    <h1>{{ $guide['title'] }}</h1>
    <p>{{ $guide['lead'] }}</p>
    <p>{{ $guide['version'] }}. Aktualizacja: {{ $guide['updatedLabel'] }}. Tekst przygotował GESOFT.</p>
    @foreach ($guide['photos'] as $photo)
        <figure><img src="{{ $photo['src'] }}" alt="{{ $photo['alt'] }}" width="1200" style="max-width:100%;height:auto"><figcaption>{{ $photo['caption'] }} Fot. <a href="{{ $photo['source'] }}">{{ $photo['author'] }} / Unsplash</a>.</figcaption></figure>
    @endforeach
    <h2>Spis treści</h2>
    <ol>@foreach ($guide['sections'] as $section)<li><a href="#{{ $section['id'] }}">{{ $section['title'] }}</a></li>@endforeach</ol>
    @foreach ($guide['sections'] as $section)
        <section id="{{ $section['id'] }}">
            <h2>{{ $section['title'] }}</h2>
            @foreach ($section['paragraphs'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
            @if (!empty($section['table']))
                <div style="overflow:auto"><table><caption>{{ $section['table']['caption'] }}</caption><thead><tr>@foreach ($section['table']['headers'] as $heading)<th>{{ $heading }}</th>@endforeach</tr></thead><tbody>@foreach ($section['table']['rows'] as $row)<tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>@endforeach</tbody></table></div>
            @endif
            @if (!empty($section['code']))<figure><figcaption>{{ $section['code']['title'] }}</figcaption><pre style="overflow:auto"><code>{{ $section['code']['text'] }}</code></pre><p>{{ $section['code']['note'] }}</p></figure>@endif
            @foreach ($section['sources'] as $source)<p>Więcej w dokumentacji: <a href="{{ $source['url'] }}">{{ $source['title'] }}</a>.</p>@endforeach
            @if (!empty($section['visual']))
                @php($visual = $guide['visuals'][$section['visual']])
                <figure><h3>{{ $visual['title'] }}</h3><img src="{{ $visual['src'] }}" alt="{{ $visual['alt'] }}" width="1200" style="max-width:100%;height:auto"><figcaption>{{ $visual['caption'] }}</figcaption></figure>
            @endif
        </section>
    @endforeach
    <p>Przykłady i wykresy przygotował GESOFT. Wartości na wykresach przyjęliśmy na potrzeby opisanych przykładów. Fotografie: <a href="https://unsplash.com/license">licencja Unsplash</a>.</p>
    <p><a href="/uslugi/laravel-vue">Aplikacje Laravel i Vue.js</a> · <a href="/kontakt">Porozmawiajmy o projekcie</a></p>
</article>
