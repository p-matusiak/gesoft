<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

### Redakcja wygenerowanych artykułów

Nowe artykuły z generatora i `articles:store` są szkicami. Nie trafiają do publicznego API, RSS ani sitemapy do czasu zatwierdzenia. Dotychczas opublikowane teksty zachowują status.

- Lista szkiców: `php artisan articles:review`
- Odczyt PL i EN: `php artisan articles:review SLUG`
- Po sprawdzeniu faktów, źródeł, języka i zgodności z ofertą: `php artisan articles:review SLUG --publish`

Przed publikacją popraw treść szkicu w bazie, jeżeli wymaga zmian. Opcja `--publish` oznacza zatwierdzenie redakcyjne i ustawia dzień publikacji. Automatyczny generator nie powinien jej używać.

### Asystent oferty (Groq / Ollama)

Publiczny widżet korzysta z `POST /api/chat`. Produkcyjny dostawca to Groq: `CHAT_PROVIDER=groq`, `GROQ_MODEL=openai/gpt-oss-20b`, `GROQ_URL=https://api.groq.com/openai/v1`. `GROQ_API_KEY` przechowujemy wyłącznie w lokalnym `backend/.env`, poza repozytorium i frontendem. Po zmianach ustawień uruchom `php artisan config:clear`. Nie wyświetlaj całej konfiguracji `chat`, ponieważ zawiera klucz.

Groq korzysta z lekkiego rozumowania (`reasoning_effort=low`) i wymuszonego schematu JSON. Backend sprawdza linki względem katalogu podstron. Groq Structured Outputs używa odpowiedzi bez strumieniowania po stronie dostawcy; widżet nadal obsługuje dotychczasowy protokół połączenia z backendem. Timeout Groq wynosi 40 sekund, a frontendu 50 sekund. Wiadomości są przesyłane do Groq — informacja o tym znajduje się w czacie. Klucz ani treści rozumowania nie trafiają do przeglądarki. Backend nie zapisuje rozmów ani klucza w logach błędów.

Każdą odpowiedź generuje model. `SiteKnowledge` przekazuje dane kontaktowe, przegląd usług i produktów oraz dopasowane sekcje podstron. Historia jest ograniczona do 7 wiadomości, poprzednie wypowiedzi do 400 znaków; aktualne pytanie do 800 znaków. Rozmowa pozostaje w pamięci strony. Limit publicznego endpointu wynosi 20 zapytań/minutę na IP. Brak globalnej blokady rozmów. Przy zbyt podobnej odpowiedzi wykonywana jest jedna dodatkowa próba wygenerowania nowej wypowiedzi.

Ollama pozostaje opcją po ustawieniu `CHAT_PROVIDER=ollama`: `OLLAMA_URL=http://192.168.88.232:11434`, `OLLAMA_MODEL=qwen3.5:4b`, `think=true`, kontekst 8192 tokenów, limit rozumowania i odpowiedzi 4096 tokenów. Backend obsługuje strumień Ollamy i podtrzymuje połączenie z klientem bez ujawniania rozumowania. Produkcyjny widżet ma krótki timeout dopasowany do Groq; powrót do powolnego lokalnego modelu z myśleniem wymaga jego ponownego dostosowania.

Weryfikacja: `php artisan test --filter=SalesChatTest` i `npm run build` we frontendzie.
