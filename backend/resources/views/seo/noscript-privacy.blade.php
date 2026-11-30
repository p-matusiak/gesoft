<article style="max-width: 720px; margin: 0 auto; padding: 24px; font-family: sans-serif; color: #1a1a1a; line-height: 1.6;">
    @include('seo.partials.nav')
    <h1>{{ $policy['title'] }}</h1>
    @if (! empty($policy['updated']))
        <p>{{ $policy['updated'] }}</p>
    @endif
    @foreach ($policy['sections'] ?? [] as $section)
        <h2>{{ $section['heading'] }}</h2>
        @foreach ($section['paragraphs'] ?? [] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
    @endforeach
</article>
