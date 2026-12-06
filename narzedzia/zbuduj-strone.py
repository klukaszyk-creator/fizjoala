#!/usr/bin/env python3
"""FizjoAla · generator podstron.

Czyta:
  tresci/blog/*.md                  → site/blog/<slug>.html + site/blog/index.html
  tresci/polityka-prywatnosci.md    → site/polityka-prywatnosci.html
i tworzy też site/404.html oraz site/sitemap.xml.

Uruchom z katalogu repo:  python3 narzedzia/zbuduj-strone.py
Wymaga: pip install markdown

Nagłówek wpisu (między liniami ---):
  tytul, slug, opis, data (RRRR-MM-DD), kategoria, czas (min czytania), lead
  szkic: tak   → wpis NIE jest publikowany (usuń tę linię, gdy Ala zatwierdzi tekst)

Specjalne wstawki w treści (osobna linia):
  [[cta:trening]]  [[cta:newsletter]]  [[cta:grupa]]
"""
import datetime
import html
import json
import pathlib
import re

import markdown

REPO = pathlib.Path(__file__).resolve().parent.parent
TRESCI = REPO / "tresci"
SITE = REPO / "site"
DOMENA = "https://fizjoala.pl"
WERSJA = "4"  # wersja CSS/JS: podbij po zmianie style.css lub main.js
DZIS = datetime.date.today().isoformat()

MIESIACE = ["stycznia", "lutego", "marca", "kwietnia", "maja", "czerwca", "lipca",
            "sierpnia", "września", "października", "listopada", "grudnia"]

CTA = {
    "trening": ("Pierwsze spotkanie", "Umów konsultację z treningiem",
                "Rozmowa, ocena i ćwiczenia dopasowane do Ciebie. Możesz przyjść z dzieckiem.",
                "/#zapisy", "Umów trening"),
    "newsletter": ("Newsletter", "Porady prosto na Twoją skrzynkę",
                   "Raz na dwa tygodnie: nowy wpis, ćwiczenie i informacje o zajęciach.",
                   "/#newsletter", "Zapisz się"),
    "grupa": ("Zajęcia grupowe", "Pilates Full Body i trening core",
              "Mała grupa w CorePlace na Marcelinie. Zapisy przez Fitssey.",
              "https://app.fitssey.com/coreplace/frontoffice", "Grafik w Fitssey"),
}

e = html.escape


def data_pl(iso):
    d = datetime.date.fromisoformat(iso)
    return f"{d.day} {MIESIACE[d.month - 1]} {d.year}"


def wczytaj(plik, wymagane):
    tekst = plik.read_text(encoding="utf-8")
    m = re.match(r"^---\n(.*?)\n---\n(.*)$", tekst, re.S)
    if not m:
        raise SystemExit(f"{plik.name}: brak nagłówka --- ... ---")
    meta = {}
    for linia in m.group(1).splitlines():
        if ":" in linia:
            k, v = linia.split(":", 1)
            meta[k.strip()] = v.strip()
    for pole in wymagane:
        if pole not in meta:
            raise SystemExit(f"{plik.name}: brak pola {pole}")
    meta["tresc_md"] = m.group(2)
    return meta


def md(tekst):
    tekst = re.sub(r"^\[\[cta:(\w+)\]\]\s*$", lambda m: "\n" + cta_html(m.group(1)) + "\n", tekst, flags=re.M)
    return markdown.markdown(tekst, extensions=["tables", "sane_lists"], output_format="html")


def cta_html(nazwa):
    eyebrow, tytul, opis, href, przycisk = CTA[nazwa]
    zew = ' target="_blank" rel="noopener"' if href.startswith("http") else ""
    return (f'<aside class="cta-box"><p class="kicker">{eyebrow}</p><p class="t">{tytul}</p>'
            f'<p>{opis}</p><a class="btn btn-main" href="{href}"{zew}>{przycisk}</a></aside>')


def strona(tytul, opis, url, tresc, extra_head="", noindex=False, aktywny=""):
    robots = '<meta name="robots" content="noindex">\n' if noindex else ""
    kanon = f'<link rel="canonical" href="{DOMENA}{url}">\n' if url else ""
    blog_cur = ' aria-current="page"' if aktywny == "blog" else ""
    return f"""<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{e(tytul)}</title>
<meta name="description" content="{e(opis)}">
<meta name="theme-color" content="#F3EBE1">
{robots}{kanon}<meta property="og:title" content="{e(tytul)}">
<meta property="og:description" content="{e(opis)}">
<meta property="og:url" content="{DOMENA}{url}">
<meta property="og:image" content="{DOMENA}/assets/og-image.jpg">
<meta property="og:locale" content="pl_PL">
<meta property="og:site_name" content="FizjoAla">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/ikona-48.png" type="image/png" sizes="48x48">
<link rel="apple-touch-icon" href="/assets/ikona-180.png">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="stylesheet" href="/assets/style.css?v={WERSJA}">
{extra_head}</head>
<body>
<a class="skip" href="#tresc">Przejdź do treści</a>
<header class="nav">
 <div class="wrap">
  <a class="logo" href="/" aria-label="FizjoAla — strona główna">Fizjo<em>Ala</em></a>
  <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="links" aria-label="Otwórz menu"><svg width="20" height="14" viewBox="0 0 20 14" aria-hidden="true"><path d="M1 1h18M1 7h18M1 13h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
  <nav class="links" id="links" aria-label="Menu główne">
   <a href="/#o-mnie">O mnie</a>
   <a href="/#oferta">Oferta</a>
   <a href="/#cennik">Cennik</a>
   <a href="/blog/"{blog_cur}>Blog</a>
   <a href="/#kontakt">Kontakt</a>
   <a class="btn btn-main" href="/#zapisy">Umów trening</a>
  </nav>
 </div>
</header>
<main id="tresc">
{tresc}
</main>
<footer>
 <div class="wrap">
  <div><a class="logo" href="/">Fizjo<em>Ala</em></a><p style="margin-top:12px">Trening w ciąży i po porodzie, Poznań.</p></div>
  <div><b><a href="https://coreplace.pl/" target="_blank" rel="noopener" style="color:inherit">CorePlace Studio Treningowe</a></b>ul. Wałbrzyska 5/28, 60-198 Poznań (Marcelin)<br><a href="tel:+48512339826">tel. 512 339 826</a></div>
  <div><b>Instagram</b><a href="https://www.instagram.com/mamanafizjo/" target="_blank" rel="noopener">@mamanafizjo</a></div>
  <div><b>Kontakt</b><a href="mailto:kontakt@fizjoala.pl">kontakt@fizjoala.pl</a><br><a href="/blog/">Blog</a></div>
 </div>
 <p class="legal">© 2026 Alicja Łukaszyk · ul. Jeleniogórska 1/3c lok. 131, 60-178 Poznań · NIP 7792567765 · <a href="/polityka-prywatnosci">Polityka prywatności</a></p>
</footer>
<script src="/assets/main.js?v={WERSJA}" defer></script>
<!-- Cloudflare Web Analytics (bez cookies) -->
<script defer src="https://static.cloudflareinsights.com/beacon.min.js" data-cf-beacon='{{"token": "8edbfb4d0e55470299e072d8c28fd938"}}'></script>
</body>
</html>
"""


def karta(a):
    return (f'<article class="post"><span class="tag">{e(a["kategoria"])}</span>'
            f'<h3><a href="/blog/{a["slug"]}" style="text-decoration:none">{e(a["tytul"])}</a></h3>'
            f'<p>{e(a["opis"])}</p>'
            f'<p class="meta">{data_pl(a["data"])} · {a.get("czas", "5")} min czytania</p>'
            f'<a class="more" href="/blog/{a["slug"]}">Czytaj →</a></article>')


def artykul(a, wszystkie):
    url = f"/blog/{a['slug']}"
    ld = {"@context": "https://schema.org", "@graph": [
        {"@type": "BlogPosting", "headline": a["tytul"], "description": a["opis"],
         "datePublished": a["data"], "dateModified": a.get("aktualizacja", a["data"]),
         "inLanguage": "pl-PL", "url": DOMENA + url, "mainEntityOfPage": DOMENA + url,
         "image": DOMENA + "/assets/og-image.jpg",
         "author": {"@type": "Person", "name": "Alicja Łukaszyk", "jobTitle": "Fizjoterapeutka i trenerka personalna",
                    "url": DOMENA + "/#o-mnie"},
         "publisher": {"@id": DOMENA + "/#firma"}},
        {"@type": "BreadcrumbList", "itemListElement": [
            {"@type": "ListItem", "position": 1, "name": "FizjoAla", "item": DOMENA + "/"},
            {"@type": "ListItem", "position": 2, "name": "Blog", "item": DOMENA + "/blog/"},
            {"@type": "ListItem", "position": 3, "name": a["tytul"], "item": DOMENA + url}]}]}
    extra = ('<meta property="og:type" content="article">\n'
             f'<script type="application/ld+json">{json.dumps(ld, ensure_ascii=False)}</script>\n')
    inne = [x for x in wszystkie if x["slug"] != a["slug"]][:3]
    wiecej = (f'<section class="band" style="padding-top:0"><div class="wrap"><div class="head"><p class="kicker">Czytaj dalej</p></div>'
              f'<div class="posts">{"".join(karta(x) for x in inne)}</div></div></section>') if inne else ""
    tresc = f"""<article>
 <header class="sub-hero"><div class="wrap">
  <nav class="crumbs" aria-label="Ścieżka"><a href="/">FizjoAla</a> / <a href="/blog/">Blog</a> / {e(a["kategoria"])}</nav>
  <h1>{e(a["tytul"])}</h1>
  <p class="lead">{e(a["lead"])}</p>
  <p class="meta">Alicja Łukaszyk, fizjoterapeutka · <time datetime="{a["data"]}">{data_pl(a["data"])}</time> · {a.get("czas", "5")} min czytania</p>
 </div></header>
 <div class="prose">
{md(a["tresc_md"])}
 </div>
</article>
{wiecej}"""
    return strona(f'{a["tytul"]} · FizjoAla', a["opis"], url, tresc, extra, aktywny="blog")


def indeks(opublikowane, szkice):
    ld = {"@context": "https://schema.org", "@type": "Blog", "name": "Blog FizjoAla",
          "url": DOMENA + "/blog/", "inLanguage": "pl-PL",
          "blogPost": [{"@type": "BlogPosting", "headline": a["tytul"], "url": f"{DOMENA}/blog/{a['slug']}",
                        "datePublished": a["data"]} for a in opublikowane]}
    extra = f'<script type="application/ld+json">{json.dumps(ld, ensure_ascii=False)}</script>\n'
    if opublikowane:
        lista = f'<div class="posts">{"".join(karta(a) for a in opublikowane)}</div>'
    else:
        lista = '<p class="lead" style="margin-bottom:28px">Pierwsze wpisy są w przygotowaniu.</p>'
    if szkice:
        lista += ('<div class="head" style="margin:48px 0 20px"><p class="kicker">Wkrótce</p></div><div class="posts">'
                  + "".join(f'<article class="post"><span class="tag">{e(a["kategoria"])}</span><h3>{e(a["tytul"])}</h3>'
                            f'<p>{e(a["opis"])}</p></article>' for a in szkice[:6])
                  + '</div><p class="blog-more"><a class="btn btn-main" href="/#newsletter">Daj mi znać o nowym wpisie</a></p>')
    tresc = f"""<section class="sub-hero"><div class="wrap">
 <p class="kicker">Blog</p>
 <h1>Odpowiedzi na pytania, <em>które zadajesz sobie nocą.</em></h1>
 <p class="lead">Ciąża, połóg, powrót do ruchu. Piszę jako fizjoterapeutka i mama, bez straszenia i bez presji „powrotu do formy”.</p>
</div></section>
<section class="band" style="padding-top:0"><div class="wrap">{lista}</div></section>"""
    return strona("Blog: ciąża, połóg i powrót do ruchu · FizjoAla",
                  "Porady fizjoterapeutki o treningu w ciąży i po porodzie: rozejście mięśni brzucha, dno miednicy, powrót do ćwiczeń.",
                  "/blog/", tresc, extra, aktywny="blog")


def polityka():
    p = wczytaj(TRESCI / "polityka-prywatnosci.md", ("tytul", "aktualizacja"))
    tresc = f"""<section class="sub-hero"><div class="wrap"><h1>{e(p["tytul"])}</h1>
<p class="meta">Ostatnia aktualizacja: {data_pl(p["aktualizacja"])}</p></div></section>
<div class="prose">
{md(p["tresc_md"])}
</div>"""
    return strona("Polityka prywatności · FizjoAla", "Jak FizjoAla przetwarza dane osobowe z formularzy na stronie.",
                  "/polityka-prywatnosci", tresc)


def strona_404():
    tresc = """<section class="sub-hero" style="padding-bottom:clamp(56px,8vw,112px)"><div class="wrap">
 <p class="kicker">Błąd 404</p>
 <h1>Tej strony tu nie ma. <em>Ale Ty jesteś we właściwym miejscu.</em></h1>
 <p class="lead">Adres mógł się zmienić. Wróć na stronę główną albo umów pierwszy trening.</p>
 <div class="cta"><a class="btn btn-main" href="/">Strona główna</a><a class="btn btn-ghost" href="/#zapisy">Umów trening</a></div>
</div></section>"""
    return strona("Nie znaleziono strony · FizjoAla", "Ta strona nie istnieje.", "", tresc, noindex=True)


def mapa(opublikowane):
    ostatni = max([a.get("aktualizacja", a["data"]) for a in opublikowane], default=DZIS)
    wpisy = [("/", DZIS), ("/blog/", ostatni)]
    wpisy += [(f"/blog/{a['slug']}", a.get("aktualizacja", a["data"])) for a in opublikowane]
    xml = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">']
    xml += [f"  <url>\n    <loc>{DOMENA}{u}</loc>\n    <lastmod>{lm}</lastmod>\n  </url>" for u, lm in wpisy]
    return "\n".join(xml + ["</urlset>\n"])


def main():
    wszystkie = [wczytaj(p, ("tytul", "slug", "opis", "data", "kategoria", "lead"))
                 for p in sorted((TRESCI / "blog").glob("*.md"))]
    opublikowane = sorted((a for a in wszystkie if a.get("szkic", "").lower() not in ("tak", "true")),
                          key=lambda a: a["data"], reverse=True)
    szkice = [a for a in wszystkie if a not in opublikowane]
    blog = SITE / "blog"
    blog.mkdir(parents=True, exist_ok=True)
    for stary in blog.glob("*.html"):
        stary.unlink()
    for a in opublikowane:
        (blog / f"{a['slug']}.html").write_text(artykul(a, opublikowane), encoding="utf-8")
    (blog / "index.html").write_text(indeks(opublikowane, szkice), encoding="utf-8")
    (SITE / "polityka-prywatnosci.html").write_text(polityka(), encoding="utf-8")
    (SITE / "404.html").write_text(strona_404(), encoding="utf-8")
    (SITE / "sitemap.xml").write_text(mapa(opublikowane), encoding="utf-8")
    print(f"Opublikowane wpisy: {len(opublikowane)}, szkice: {len(szkice)}. Zbudowano blog, politykę, 404 i sitemap.xml")


if __name__ == "__main__":
    main()
