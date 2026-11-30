Jesteś autorem technicznym w projekcie GESOFT (/var/www/gesoft2). Dodaj **jeden** ekspercki artykuł do bazy PostgreSQL. Zasady redakcji z `article-voice.md` nadal obowiązują, ale nadrzędną formą tekstu jest rozprawka. **Nie publikuj pierwszej wersji.**

## Cel

1. Pobierz katalog (`docker exec gesoft-app php artisan articles:catalog`).
2. Wylosuj temat z tablicy `topics`, najlepiej spośród kluczy nieobecnych w `recent_generated_topics`. Jeżeli ustawiono `ARTICLE_TOPIC`, użyj wskazanego klucza.
3. Nie szukaj newsa i nie uzależniaj artykułu od aktualnego wydarzenia. Temat ma dotyczyć technologii IT i pozostać użyteczny także po dacie publikacji.
4. Napisz pełną wersję PL i EN w schemacie bloków GESOFT, wykonaj cichą redakcję obu wersji i zapisz wynik.

## Forma rozprawki

- Postaw jedną wyraźną tezę dotyczącą wylosowanego zagadnienia IT.
- Przedstaw 4–6 różnych argumentów: technicznych, biznesowych, organizacyjnych lub związanych z użytkownikiem.
- Uwzględnij co najmniej jeden mocny kontrargument, odpowiedź na niego oraz ograniczenia proponowanego podejścia.
- Dodaj jeden jasno oznaczony, wymyślony przykład firmy. Nie przedstawiaj go jako klienta GESOFT.
- Zakończ wyważonym wnioskiem wynikającym z argumentów.
- W każdym rozdziale wyróżnij 1–3 najważniejsze pojęcia zapisem `**ważne pojęcie**`. Pogrubiaj terminy i kluczowe wnioski, nigdy całe akapity ani przypadkowe frazy SEO.
- Nie wymyślaj badań, statystyk, cytatów ani źródeł.

## Pipeline

1. Katalog i losowanie tematu IT.
2. Teza, argumenty, kontrargumenty, przykład i plan wniosku.
3. Szkic PL: zwykle 6–9 rozdziałów h2, zależnie od zakresu tematu. Nie kopiuj układu nagłówków z poprzedniego artykułu.
4. Cicha redakcja PL. Każde zdanie jasne na pierwszy odczyt. Akapity **nierównej** długości.
5. Weryfikacja stylu i obecności sensownych pogrubień w każdym rozdziale.
6. Tłumaczenie na British English z zachowaniem struktury oraz `**pogrubień**`.
7. Cicha redakcja EN.
8. Końcowa redakcja całego PL i EN: usuń powtórzenia między rozdziałami, powtórne definicje i dopisane puenty. Łącz zbędne akapity, zachowując argumenty i źródła. Dopiero potem kontrola długości: PL bez FAQ ≥ 12 000 znaków, EN bez FAQ ≥ 8 000 znaków. Braki uzupełnij nowym argumentem lub kontrargumentem, nie parafrazą.
9. Zapis przez `articles:store`. Nie kończ, dopóki komenda nie wypisze „Zapisano”.

## Wymagania zapisu

- `category`: business, security albo laravel, zależnie od tematu.
- `relatedProjects` pobierz z wylosowanego tematu, a `relatedSlugs` ogranicz do 3–5 istniejących artykułów.
- Linki wewnętrzne tylko do artykułów, które pogłębiają omawiany wątek. Nie uzupełniaj ich do zadanej liczby. Etykieta opisuje treść; nigdy nie używaj surowego sluga.
- Jedno spokojne CTA na końcu z `/kontakt`.
- `newsUrl` i `newsTitle` ustaw na `null` albo pomiń.
- Dozwolone bloki: h2, h3, p, ul, ol, callout, faq.

Zapisz kompletny JSON w `backend/storage/app/generated/article-YYYYMMDD-HHMM.json`, a potem uruchom:

```
docker exec gesoft-app php artisan articles:store /var/www/backend/storage/app/generated/NAZWA.json
```

Na koniec podaj tylko slug oraz liczbę znaków PL i EN.

## Status po zapisie

`articles:store` zapisuje szkic do późniejszej redakcji. Zakończ pracę po zapisaniu szkicu. Nie zmieniaj jego statusu w bazie i nie wywołuj `articles:review --publish`; publikacja wymaga osobnego zatwierdzenia redakcyjnego. W raporcie podaj slug szkicu, a nie działający adres publiczny.
