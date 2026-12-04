# FizjoAla

Strona **Alicji Łukaszyk**: fizjoterapeutki i trenerki kobiet w ciąży i po porodzie, Core Place, Poznań-Marcelin.
Docelowa domena: **fizjoala.pl**.

## Co jest w repozytorium

| Folder | Zawartość |
|---|---|
| `motyw/fizjoala/` | Motyw blokowy WordPress (FSE): sekcje strony, formularz zapytań o trening, newsletter, reelsy z Instagrama, blog, FAQ, polityka prywatności, ustawienia w panelu (Ustawienia → FizjoAla). |
| `podglad/` | Statyczny podgląd strony w jednym pliku HTML (bez działających formularzy). |
| `docs/INSTRUKCJA.md` | Instalacja krok po kroku: hosting, domena, motyw, e-maile, newsletter, SEO. |
| `docs/ZDJECIA.md`, `docs/PRZEGLAD.jpg` | Które zdjęcie jest w którym miejscu strony. |
| `narzedzia/` | `spakuj.sh` buduje `fizjoala.zip` do wgrania w WordPressie; `obrobka_zdjec.py` kadruje i wyrównuje kolor nowych zdjęć. |

## Szybki start

```bash
./narzedzia/spakuj.sh
```

Potem w WordPressie: **Wygląd → Motywy → Dodaj nowy → Wyślij motyw** i wybierz `fizjoala.zip`. Po włączeniu motyw sam tworzy strony, menu, kategorie bloga i szkice wpisów. Szczegóły w `docs/INSTRUKCJA.md`.

## Wymagania

WordPress 6.6+, PHP 7.4+ (zalecane 8.2). Bez wtyczek; opcjonalnie WP Mail SMTP, MailerLite, Yoast/Rank Math, WooCommerce.

## Paleta

| Nazwa | Kolor | Skąd |
|---|---|---|
| Dąb | `#F3EBE1` | jasne drewno sali |
| Dąb ciemny | `#E3CBA8` | panele ścienne |
| Papier | `#FBF7F2` | karty, formularze |
| Czekolada | `#3B2A27` | koszulka Ali |
| Pudrowy róż | `#EBD3C8` | akcent, odcienie skóry i strojów |
| Śliwka | `#7A4F4A` | spodnie klientek, akcent tekstu |

Fonty: Fraunces i Figtree, hostowane w motywie (bez Google Fonts).
