# FizjoAla — instrukcja uruchomienia strony

Motyw WordPress: `fizjoala.zip` (budujesz go poleceniem `narzedzia/spakuj.sh` albo bierzesz gotowy plik z czatu).

## 1. Hosting i domena (OVH)
Domena **fizjoala.pl** jest w OVH.

**A. Hosting też w OVH (najprościej):**
1. Panel OVH → **Web Cloud → Hosting** → zamów hosting (wystarczy najmniejszy plan z WordPressem; PHP 8.2).
2. Przy zamówieniu wybierz domenę **fizjoala.pl**. OVH sam ustawi DNS i darmowy certyfikat SSL (Let's Encrypt).
3. W hostingu: **Moduły w 1 kliknięciu → Dodaj moduł → WordPress**, domena fizjoala.pl, język **polski**.
4. Po instalacji włącz SSL (zakładka **Multisite** → przy domenie „SSL” → włącz) i sprawdź, że strona otwiera się pod `https://fizjoala.pl`.

**B. Hosting u innej firmy:**
1. W panelu hostingu dodaj domenę fizjoala.pl i odczytaj adres IP serwera (albo jego serwery DNS).
2. Panel OVH → **Web Cloud → Nazwy domen → fizjoala.pl → Strefa DNS**: zmień rekord **A** dla `fizjoala.pl` i `www` na IP hostingu
   (albo w zakładce **Serwery DNS** wpisz serwery DNS hostingu).
3. Zmiana działa po kilku godzinach (maks. do 24–48 h). Potem w hostingu włącz SSL i zainstaluj WordPressa (język **polski**).

Tytuł witryny: **FizjoAla — Alicja Łukaszyk** (motyw ustawi go sam, jeśli zostawisz domyślny).

## 2. Wgranie motywu
1. Kokpit WordPressa → **Wygląd → Motywy → Dodaj nowy motyw → Wyślij motyw na serwer**.
2. Wybierz `fizjoala.zip` → **Zainstaluj** → **Włącz**.
3. Po włączeniu motyw sam tworzy:
   - strony: Strona główna, O mnie, Oferta, Kontakt, Blog, Polityka prywatności,
   - stronę główną i stronę wpisów,
   - ładne linki (`/o-mnie/`),
   - kategorie bloga: Ciąża, Po porodzie, Trening i ruch,
   - **8 szkiców wpisów** (Wpisy → Szkice): Ala je uzupełnia i publikuje.

## 3. Ustawienia (najważniejsze)
**Ustawienia → FizjoAla**. Tu zmieniasz bez dotykania kodu:
- e-mail, na który przychodzą zapytania,
- telefon, adres i strona studia, **kod pocztowy studia** (do uzupełnienia),
- link do Fitssey (zajęcia grupowe),
- dane firmy: nazwa, adres rejestrowy, NIP (już wpisane),
- ceny (250 zł / 360 zł),
- reelsy z Instagrama: jedna linia na reel w formacie
  `link | tytuł | opis | zdjęcie-okładka.webp`,
- klucz MailerLite (opcjonalnie, punkt 6).

## 4. Zapytania o trening
- Formularz na stronie głównej (sekcja „Umów pierwszy trening”) zapisuje każde zapytanie w kokpicie: **Zapytania**.
- Na każde zapytanie przychodzi też e-mail z możliwością „Odpowiedz” prosto do klientki.
- Status „Umówione” zmieniasz w edycji zapytania.
- Zapytania starsze niż 12 miesięcy kasują się same (RODO).
- Formularz celowo **nie pyta o zdrowie** (to dane wrażliwe): o tym rozmawiacie na konsultacji.
- Formularz ma zabezpieczenia przed spamem (ukryte pole, kontrola czasu, limit 5 zgłoszeń na godzinę z jednego adresu).

## 5. Żeby e-maile docierały (ważne!)
Bez tego powiadomienia często lądują w spamie.
1. Wtyczki → Dodaj nową → **WP Mail SMTP** → zainstaluj i włącz.
2. Skonfiguruj wysyłkę przez skrzynkę Gmail (opcja „Google / Gmail”) albo przez pocztę z hostingu (np. kontakt@fizjoala.pl: w OVH skrzynkę zakładasz w **Web Cloud → E-maile**, dane SMTP: `ssl0.ovh.net`, port 465).
3. Wyślij e-mail testowy z ustawień wtyczki.

## 6. Newsletter
- Domyślnie zapisy trafiają do kokpitu: **Zapytania → Subskrybenci**, z przyciskiem **Eksport CSV**.
- Opcjonalnie MailerLite (darmowe do 1000 osób):
  1. Załóż konto.
  2. Integrations → API → wygeneruj token.
  3. Wklej token w Ustawienia → FizjoAla, plus ID grupy.
  4. Od tej pory zapisy idą prosto do MailerLite.

## 7. Edycja treści
- **Wygląd → Edytor**: strona główna, nagłówek i stopka. Sekcje to wzorce: klikasz w tekst i zmieniasz.
- Zdjęcia motywu są w `assets/img/`. Najprościej podmienić zdjęcie w edytorze (kliknij obraz → Zamień), wgrywając nowe do Mediów.
- Wpisy bloga: **Wpisy**. Pod każdym wpisem automatycznie pojawia się zaproszenie na trening i zapis do newslettera.
- FAQ: Wygląd → Edytor → Strona główna → sekcja pytań (bloki „Szczegóły”).

## 8. SEO (opcjonalnie)
Motyw ma podstawowe SEO:
- opis strony,
- znaczniki do udostępniania na Facebooku,
- dane firmy dla Google (adres, telefon, ceny).

Jeśli zainstalujesz **Yoast SEO** albo **Rank Math**, motyw sam ustąpi im miejsca.

Po starcie:
1. Dodaj stronę do **Google Search Console**.
2. Załóż **Profil Firmy w Google** (wizytówka w Mapach). Tam zbierajcie prawdziwe opinie i dopiero wtedy dodamy je na stronę.

## 9. Polityka prywatności
Strona jest wygenerowana z danymi z ustawień. **Do sprawdzenia przez prawnika** przed publikacją, zwłaszcza po dodaniu sklepu lub narzędzi analitycznych (wtedy też baner cookies, np. wtyczka Complianz).

## 10. Sklep w przyszłości
Motyw ma włączoną obsługę **WooCommerce**. Gdy przyjdzie czas, zainstaluj wtyczkę i dopasujemy wygląd. Do tego płatności (Przelewy24 / PayU) i regulamin sklepu.

## Kopie zapasowe i aktualizacje
- Włącz automatyczne kopie w hostingu albo zainstaluj wtyczkę UpdraftPlus.
- Aktualizuj WordPressa i wtyczki raz w miesiącu.
