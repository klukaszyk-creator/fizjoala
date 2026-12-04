# FizjoAla

Strona **Alicji Łukaszyk**: fizjoterapeutki i trenerki kobiet w ciąży i po porodzie, CorePlace, Poznań-Marcelin.
Docelowa domena: **fizjoala.pl**.

## Co jest w repozytorium

| Folder | Zawartość |
|---|---|
| `site/` | **Strona fizjoala.pl** (statyczna, jak Strefa Tempa): strona główna, blog, polityka prywatności, 404, ikony, sitemap. Publikuje ją Cloudflare przy każdym pushu do `main`. |
| `wrangler.jsonc` | Konfiguracja Cloudflare Workers (nazwa projektu `fizjoala`, pliki z `site/`). |
| `integracje/google-apps-script.gs` | Formularz zapytań i newsletter → Arkusz Google + powiadomienie e-mail. |
| `tresci/` | Treści w Markdown: `blog/*.md` (8 szkiców do napisania przez Alę) i `polityka-prywatnosci.md`. |
| `narzedzia/zbuduj-strone.py` | Buduje blog, politykę, 404 i `sitemap.xml` z `tresci/`. |
| `narzedzia/obrobka_zdjec.py` | Kadruje i wyrównuje kolor nowych zdjęć. |
| `docs/WDROZENIE.md` | **Wdrożenie krok po kroku**: Arkusz Google, Cloudflare, domena OVH, poczta, Search Console, Profil firmy w Google. |
| `docs/ZDJECIA.md`, `docs/PRZEGLAD.jpg` | Które zdjęcie jest w którym miejscu strony. |
| `motyw/fizjoala/` | Zapasowo: motyw WordPress z tą samą szatą (np. gdyby kiedyś był potrzebny sklep WooCommerce). Instrukcja: `docs/INSTRUKCJA.md`, paczka: `narzedzia/spakuj.sh`. |

## Szybki start

```bash
python3 -m pip install markdown
python3 narzedzia/zbuduj-strone.py
cd site && python3 -m http.server 8000
```

Wdrożenie: `docs/WDROZENIE.md`.

## Paleta

| Nazwa | Kolor | Skąd |
|---|---|---|
| Dąb | `#F3EBE1` | jasne drewno sali |
| Dąb ciemny | `#E3CBA8` | panele ścienne |
| Papier | `#FBF7F2` | karty, formularze |
| Czekolada | `#3B2A27` | koszulka Ali |
| Pudrowy róż | `#EBD3C8` | akcent, odcienie skóry i strojów |
| Śliwka | `#7A4F4A` | spodnie klientek, akcent tekstu |

Fonty: Fraunces i Figtree, hostowane lokalnie w `site/assets/fonts/` (bez Google Fonts).
