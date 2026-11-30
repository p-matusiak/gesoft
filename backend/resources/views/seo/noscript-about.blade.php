<article style="max-width: 720px; margin: 0 auto; padding: 24px; font-family: sans-serif; color: #1a1a1a; line-height: 1.6;">
    @include('seo.partials.nav')
    <h1>{{ $locale === 'en' ? 'About GESOFT' : 'O GESOFT' }}</h1>
    <p>{{ $locale === 'en' ? 'GESOFT is a software business run by Paweł Matusiak. Our services cover web applications in Laravel and Vue.js, and native Android applications in Kotlin.' : 'GESOFT to firma programistyczna prowadzona przez Pawła Matusiaka. Oferta obejmuje aplikacje webowe w Laravel i Vue.js oraz natywne aplikacje Android w Kotlinie.' }}</p>
    <p>{{ $locale === 'en' ? 'We start by discussing how your business works: who will use the application, what data they need and which systems it must connect to. This helps us define and estimate the first version.' : 'Rozmowę o projekcie zaczynamy od sposobu pracy firmy: kto będzie korzystać z aplikacji, jakie dane są potrzebne i z czym system ma się łączyć. Na tej podstawie ustalamy zakres pierwszej wersji i wycenę.' }}</p>
    <p>{{ $locale === 'en' ? 'Before development starts, we agree on the schedule, payments and acceptance process. On completion, we hand over the source code and repository access. The warranty covers defects for 6 months.' : 'Przed rozpoczęciem prac uzgadniamy harmonogram, płatności i sposób odbioru. Po zakończeniu projektu przekazujemy kod źródłowy i dostęp do repozytorium. Gwarancja obejmuje poprawki błędów przez 6 miesięcy.' }}</p>
    <p><a href="https://gesoft.pl/autor/pawel-matusiak">{{ $locale === 'en' ? 'Author page: Paweł Matusiak' : 'Strona autora: Paweł Matusiak' }}</a></p>
    <p><a href="https://gesoft.pl/uslugi">{{ $locale === 'en' ? 'Services' : 'Usługi' }}</a> · <a href="https://gesoft.pl/kontakt">Kontakt</a></p>
</article>
