# FizjoAla · wdrożenie fizjoala.pl krok po kroku

Strona jest statyczna (HTML, CSS, trochę JS), tak jak Strefa Tempa. Bez WordPressa, bez serwera, bez opłat za hosting.

| Element | Gdzie | Koszt |
|---|---|---|
| Kod strony | GitHub `klukaszyk-creator/fizjoala`, folder `site/` | 0 zł |
| Hosting i HTTPS | Cloudflare Workers (statyczne pliki) | 0 zł |
| Domena | OVH (zostaje w OVH, zmieniamy tylko serwery DNS) | abonament domeny |
| Formularze | Arkusz Google + Apps Script | 0 zł |
| Poczta kontakt@fizjoala.pl | Cloudflare Email Routing → Gmail Ali | 0 zł |

Kolejność ma znaczenie: **1 → 2 → 3 → 4 → 5**, potem 6–8 w dowolnym momencie.

---

## Krok 1. Arkusz Google na zapytania (ok. 15 min)

Zrób to na koncie Google **Ali** (alicjalukaszyktrener@gmail.com), bo to ona ma dostawać zapytania i być właścicielką danych.

1. Wejdź na **sheets.new** i nazwij arkusz „FizjoAla · zapytania”.
2. W arkuszu: **Rozszerzenia → Apps Script**.
3. Usuń przykładowy kod i wklej całą zawartość pliku `integracje/google-apps-script.gs`. Zapisz (ikona dyskietki).
4. Z listy funkcji u góry wybierz **`test`** i kliknij **▶ Uruchom**. Google poprosi o uprawnienia: *Przejrzyj uprawnienia → wybierz konto → Zaawansowane → Przejdź do projektu (niebezpieczne) → Zezwól*. To normalne dla własnego skryptu.
5. Sprawdź, czy w arkuszu pojawiła się zakładka **Zapytania** z wierszem „Test”. Usuń ten wiersz.
6. Wybierz funkcję **`ustawWyzwalacz`** i kliknij **▶ Uruchom** (raz). Od teraz co noc stare zapytania (> 12 miesięcy) usuwają się same (RODO).
7. **Wdróż → Nowe wdrożenie** → ikona koła zębatego → **Aplikacja internetowa**:
   - Opis: `fizjoala.pl`
   - Wykonaj jako: **Ja**
   - Kto ma dostęp: **Każdy**
8. **Wdróż** i skopiuj **URL aplikacji internetowej** (kończy się na `/exec`).
9. **Podeślij mi ten adres w rozmowie**, a wpiszę go do `site/assets/main.js` (`const ENDPOINT = "";`). Możesz też wpisać go sama na GitHubie: plik → ołówek → Commit changes.

> Uwaga: dopóki domena kontakt@fizjoala.pl nie działa (krok 5), zmień na chwilę w skrypcie `EMAIL_POWIADOMIEN` na `alicjalukaszyktrener@gmail.com`. Albo zostaw, a powiadomienia zaczną przychodzić po kroku 5.

Po każdej zmianie kodu w Apps Script: **Wdróż → Zarządzaj wdrożeniami → ołówek → Wersja: Nowa wersja → Wdróż**. Adres `/exec` się nie zmienia.

---

## Krok 2. Cloudflare: publikacja strony z GitHuba (ok. 10 min)

Konto Cloudflare z poprzedniego projektu (Strefa Tempa) może zostać to samo.

1. **dash.cloudflare.com → Workers & Pages → Create application → Import a repository**.
2. Jeśli GitHub pyta o dostęp: **Configure GitHub App** → dodaj repo **`fizjoala`** (zostaw `claude-design-setup`).
3. Wybierz repo `fizjoala`. Ustawienia:
   - Project name: **`fizjoala`** (musi być identyczna jak `name` w `wrangler.jsonc`)
   - Build command: **puste**
   - Deploy command: **`npx wrangler deploy`** (domyślne)
   - Path / Root directory: **puste**
4. **Deploy**. Po ok. minucie strona działa pod `fizjoala.<twoja-nazwa>.workers.dev`. Otwórz i sprawdź.

Od teraz każdy push do gałęzi `main` publikuje stronę automatycznie.

---

## Krok 3. Domena fizjoala.pl: DNS z OVH do Cloudflare (10 min + czekanie)

Domena zostaje opłacana w OVH. Przenosimy tylko „książkę adresową” (DNS) do Cloudflare.

1. Cloudflare: **Add a domain** (Onboard a domain) → `fizjoala.pl` → plan **Free** → **Quick scan** → Continue.
   Na liście rekordów możesz **usunąć** rekordy A/CNAME wskazujące na parking OVH (`fizjoala.pl`, `www`). Rekordy **MX** od OVH też możesz usunąć, jeśli nie kupowałaś poczty w OVH.
2. Cloudflare pokaże **dwa serwery nazw**, np. `anna.ns.cloudflare.com` i `bob.ns.cloudflare.com`. Zapisz je.
3. **OVH Manager → Web Cloud → Nazwy domen → fizjoala.pl**:
   - zakładka **DNSSEC**: jeśli jest **włączony, wyłącz** (inaczej domena przestanie działać po zmianie),
   - zakładka **Serwery DNS → Zmień serwery DNS** → usuń serwery OVH (`dnsXX.ovh.net`, `nsXX.ovh.net`), wpisz dwa serwery Cloudflare → **Zastosuj konfigurację**.
4. Poczekaj na e-mail z Cloudflare „fizjoala.pl is now active” (zwykle 15 min – kilka godzin, maks. 24–48 h).

---

## Krok 4. Podpięcie domeny do strony + www (5 min)

1. Cloudflare → **Workers & Pages → fizjoala → Settings → Domains & Routes → Add → Custom domain** → `fizjoala.pl` → Add.
2. To samo dla `www.fizjoala.pl`.
3. Przekierowanie www → bez www (jak w Strefie Tempa): Cloudflare → domena **fizjoala.pl → Rules → Redirect Rules → Create rule**:
   - Nazwa: `www na apex`
   - Warunek (Edit expression): `(http.host eq "www.fizjoala.pl")`
   - Then: **Dynamic**, wyrażenie: `concat("https://fizjoala.pl", http.request.uri.path)`
   - Status: **301**, zaznacz **Preserve query string** → Deploy.
4. Sprawdź: `https://fizjoala.pl` działa, `https://www.fizjoala.pl` przenosi na `https://fizjoala.pl`.

---

## Krok 5. Poczta kontakt@fizjoala.pl (5 min)

1. Cloudflare → domena **fizjoala.pl → Email → Email Routing → Get started**.
2. Custom address: **`kontakt`** → Destination: **alicjalukaszyktrener@gmail.com** → Create.
3. Ala dostanie mail weryfikacyjny od Cloudflare. Kliknij link.
4. Cloudflare zapyta o dodanie rekordów MX i SPF. Kliknij **Add records and enable**.
5. Test: wyślij maila na kontakt@fizjoala.pl z innej skrzynki.

Odpowiadanie „jako kontakt@fizjoala.pl” z Gmaila: Gmail → Ustawienia → Konta → *Wyślij pocztę jako* (wymaga serwera SMTP, np. darmowego hasła aplikacji Gmail). To opcjonalne, odpowiedzi z adresu Gmail są w porządku.

---

## Krok 6. Google Search Console (10 min)

1. **search.google.com/search-console** (konto Ali) → Dodaj usługę → **Domena** → `fizjoala.pl`.
2. Google pokaże rekord **TXT**. Cloudflare → fizjoala.pl → **DNS → Records → Add record**: Type `TXT`, Name `@`, Content: wklejony tekst → Save.
3. Wróć do Search Console → **Zweryfikuj**.
4. **Mapy witryn** → wpisz `sitemap.xml` → Prześlij.
5. **Sprawdzanie adresu URL** → `https://fizjoala.pl/` → **Poproś o zindeksowanie**.

---

## Krok 7. Profil firmy w Google (Mapy) (15 min + weryfikacja)

1. **business.google.com** → Dodaj firmę → nazwa: **FizjoAla — Alicja Łukaszyk** (lub „Alicja Łukaszyk Fizjoterapia i trening”).
2. Kategoria główna: **Fizjoterapeuta**; dodatkowe: **Trener osobisty**.
3. Lokalizacja: **tak**, adres studia: ul. Wałbrzyska 5/28, Poznań. (Jeśli CorePlace ma już swój profil pod tym adresem, to w porządku: to inna firma w tym samym miejscu.)
4. Telefon 512 339 826, strona `https://fizjoala.pl`.
5. Weryfikacja: Google zwykle prosi o krótkie nagranie wideo (szyld/wejście, wnętrze studia, Ala przy pracy) albo kartkę pocztą.
6. Po weryfikacji: godziny, zdjęcia (z folderu `site/img/`), opis, usługi z cenami (250 zł / 360 zł).

Prawdziwe opinie: po kilku treningach poproś klientki o opinię linkiem z profilu („Poproś o opinie”). Na stronie nie publikujemy opinii, których nie mamy.

---

## Krok 8. Test na żywo

1. Otwórz **fizjoala.pl** na telefonie.
2. Wyślij zapytanie testowe (imię „Test”).
3. Sprawdź: wiersz w arkuszu „Zapytania” i mail na kontakt@fizjoala.pl (czyli w Gmailu).
4. Zapisz się testowo do newslettera i sprawdź zakładkę „Newsletter”.
5. Usuń wiersze testowe.

---

## Na co dzień

- **Zapytania:** arkusz → kolumna *Status* (Do kontaktu → Umówione / Klientka / Nie teraz).
- **Nowy wpis na blogu:** plik w `tresci/blog/` (szkice są gotowe, 8 tematów). Ala pisze treść, usuwa linię `szkic: tak`, potem:
  ```bash
  pip install markdown
  python3 narzedzia/zbuduj-strone.py
  ```
  i commit + push. Albo: wyślij mi tekst, a ja zrobię resztę.
- **Zmiana zdjęć:** `narzedzia/obrobka_zdjec.py` (kadr i korekcja koloru), pliki do `site/img/`.
- **Newsletter:** adresy są w zakładce „Newsletter” (bez wypisanych). Do wysyłki można użyć np. MailerLite (darmowy do 1000 osób) i zaimportować listę. W każdej wiadomości musi być link do wypisu.

## Podgląd na komputerze

```bash
cd site && python3 -m http.server 8000
```

i wejdź na http://localhost:8000.

---

## Stan konfiguracji (5 grudnia 2026)

- Worker `fizjoala` (Workers Builds z repo `fizjoala`, gałąź `main`, deploy `npx wrangler deploy`). Adres zapasowy: fizjoala.k-lukaszyk-biz.workers.dev.
- Custom domains: `fizjoala.pl` i `www.fizjoala.pl`. Redirect Rule `www na apex`: `(http.host eq "www.fizjoala.pl")` → `concat("https://fizjoala.pl", http.request.uri.path)`, 301, z query stringiem.
- DNS w Cloudflare (serwery `elliott` i `marissa.ns.cloudflare.com`), DNSSEC w OVH wyłączony. Rekordy parkingu i poczty OVH usunięte.
- Email Routing włączony (MX, SPF, DKIM Cloudflare). Adres docelowy: alicjalukaszyktrener@gmail.com (wymaga kliknięcia linku weryfikacyjnego), reguła `kontakt@fizjoala.pl` → ten adres.
- Formularze: Apps Script `/exec` wpisany w `site/assets/main.js`.
- Środowisko Claude Code `fizjoala`: token API Cloudflare (konto + wszystkie strefy, Edit) zapisany jako sekret sieciowy.
