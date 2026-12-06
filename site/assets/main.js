// FizjoAla · menu, reelsy i formularze → Arkusz Google

// Adres aplikacji internetowej Google Apps Script (kończy się na /exec).
// Instrukcja: docs/WDROZENIE.md, krok 1 „Arkusz Google”.
// Dopóki jest pusty, formularze tylko sprawdzają dane i pokazują komunikat testowy.
const ENDPOINT = "https://script.google.com/macros/s/AKfycbyZL2fhYM0A1A190XLJ0wyoHzmL0en5_GAownL8zl7orFCiji70nhIiut0Na6pcTxse/exec";

const $ = (s, el = document) => el.querySelector(s);

// Menu mobilne
const menuBtn = $("#menuBtn");
const links = $("#links");
if (menuBtn && links) {
  const ustawMenu = (o) => {
    links.classList.toggle("open", o);
    menuBtn.setAttribute("aria-expanded", o);
    menuBtn.setAttribute("aria-label", o ? "Zamknij menu" : "Otwórz menu");
  };
  menuBtn.addEventListener("click", () => ustawMenu(!links.classList.contains("open")));
  links.addEventListener("click", (e) => { if (e.target.closest("a")) ustawMenu(false); });
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") ustawMenu(false); });
}

// Karuzela reelsów
const rail = $("#rail");
if (rail) {
  const spokojnie = () => matchMedia("(prefers-reduced-motion: reduce)").matches;
  document.querySelectorAll(".rail-nav button").forEach((b) =>
    b.addEventListener("click", () => {
      const w = rail.firstElementChild.getBoundingClientRect().width + 16;
      rail.scrollBy({ left: w * Number(b.dataset.dir), behavior: spokojnie() ? "auto" : "smooth" });
    }));
  rail.addEventListener("keydown", (e) => {
    if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
      e.preventDefault();
      rail.scrollBy({ left: (e.key === "ArrowRight" ? 1 : -1) * 260 });
    }
  });
}

// Wspólna wysyłka do Apps Script.
// text/plain = zwykłe zapytanie bez preflight, które Apps Script obsługuje bez dodatkowej konfiguracji.
async function wyslij(dane) {
  const res = await fetch(ENDPOINT, { method: "POST", body: JSON.stringify(dane) });
  const wynik = await res.json();
  if (!wynik.ok) throw new Error(wynik.error || "błąd");
}

function komunikat(el, tekst, ok) {
  el.className = "note status " + (ok ? "is-ok" : "is-error");
  el.textContent = tekst;
}

const cyfry = (s) => s.replace(/\D/g, "");
const poprawnyEmail = (s) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(s);

// Formularz zapytania o trening
const ask = $("#ask");
if (ask) {
  const status = $("#ask-status");
  const button = $('button[type="submit"]', ask);
  const ETYKIETA = button.textContent;

  // Karty „Jestem w ciąży / po porodzie” od razu zaznaczają ścieżkę w formularzu.
  document.querySelectorAll("[data-path]").forEach((a) =>
    a.addEventListener("click", () => {
      const r = $(`input[name="sciezka"][value="${a.dataset.path}"]`, ask);
      if (r) r.checked = true;
    }));

  ask.addEventListener("submit", async (e) => {
    e.preventDefault();
    const imie = ask.imie.value.trim();
    const tel = cyfry(ask.telefon.value);
    const email = ask.email.value.trim();
    let blad = null;
    if (!imie) blad = [ask.imie, "Wpisz swoje imię."];
    else if (!(tel.length === 9 || (tel.length === 11 && tel.startsWith("48")))) blad = [ask.telefon, "Sprawdź numer telefonu (9 cyfr)."];
    else if (email && !poprawnyEmail(email)) blad = [ask.email, "Sprawdź adres e-mail."];
    else if (!ask.zgoda.checked) blad = [ask.zgoda, "Zaznacz zgodę, żebym mogła odpowiedzieć na zapytanie."];
    ask.querySelectorAll("[aria-invalid]").forEach((el) => el.removeAttribute("aria-invalid"));
    if (blad) {
      blad[0].setAttribute("aria-invalid", "true");
      blad[0].focus();
      komunikat(status, blad[1], false);
      return;
    }

    const dane = {
      typ: "zapytanie",
      imie,
      telefon: ask.telefon.value.trim(),
      email,
      sciezka: ask.sciezka.value,
      rodzaj: ask.rodzaj.value,
      terminy: ask.terminy.value.trim(),
      strona: ask.strona.value, // pułapka na boty
    };

    if (!ENDPOINT) {
      komunikat(status, "Wersja testowa: dane są poprawne, ale formularz nie jest jeszcze podłączony do arkusza.", true);
      return;
    }
    button.disabled = true;
    button.textContent = "Wysyłam…";
    try {
      await wyslij(dane);
      ask.reset();
      komunikat(status, `Dziękuję, ${imie}! Odezwę się w ciągu 1–2 dni, żeby ustalić termin.`, true);
    } catch {
      komunikat(status, "Nie udało się wysłać. Spróbuj ponownie, zadzwoń (665 664 854) albo napisz na kontakt@fizjoala.pl.", false);
    } finally {
      button.disabled = false;
      button.textContent = ETYKIETA;
    }
  });
}

// Newsletter
const news = $("#newsForm");
if (news) {
  const status = $("#news-status");
  const button = $('button[type="submit"]', news);
  news.addEventListener("submit", async (e) => {
    e.preventDefault();
    const email = news.email.value.trim();
    if (!poprawnyEmail(email)) { news.email.focus(); komunikat(status, "Wpisz poprawny adres e-mail.", false); return; }
    if (!news.zgoda.checked) { news.zgoda.focus(); komunikat(status, "Zaznacz zgodę na newsletter.", false); return; }
    if (!ENDPOINT) { komunikat(status, "Wersja testowa: adres poprawny, ale zapis nie jest jeszcze podłączony.", true); return; }
    button.disabled = true;
    try {
      await wyslij({ typ: "newsletter", email, strona: news.strona.value });
      news.reset();
      komunikat(status, "Dziękuję! Jesteś na liście. Pierwsza wiadomość przyjdzie razem z nowym wpisem.", true);
    } catch {
      komunikat(status, "Nie udało się zapisać. Spróbuj ponownie za chwilę.", false);
    } finally {
      button.disabled = false;
    }
  });
}

// Reelsy: odtwarzanie na stronie w okienku.
// Jeśli reel ma plik wideo (data-video), film startuje od razu po kliknięciu.
// Bez pliku: osadzony odtwarzacz Instagrama (ładuje się dopiero po kliknięciu, start wymaga kliknięcia „play”).
const reelBox = $("#reelBox");
if (reelBox && typeof reelBox.showModal === "function") {
  const ramka = $(".reel-frame", reelBox);
  const ig = $("#reelIg");
  let ostatni = null;
  const zamknij = () => reelBox.close();
  reelBox.addEventListener("close", () => {
    const v = $("video", ramka);
    if (v) v.pause();
    ramka.replaceChildren(); // zatrzymuje film i zwalnia pamięć
    reelBox.classList.remove("is-video");
    if (ostatni) ostatni.focus();
  });
  $("#reelClose").addEventListener("click", zamknij);
  reelBox.addEventListener("click", (e) => { if (e.target === reelBox) zamknij(); });
  document.querySelectorAll("[data-reel]").forEach((a) =>
    a.addEventListener("click", (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey) return; // nowa karta: zostaw link
      e.preventDefault();
      ostatni = a;
      ig.href = a.href;
      const tytul = a.querySelector(".cap").firstChild.textContent.trim();
      if (a.dataset.video) {
        const v = document.createElement("video");
        v.src = a.dataset.video;
        v.poster = a.querySelector("img").currentSrc || a.querySelector("img").src;
        v.controls = true;
        v.playsInline = true;
        v.preload = "auto";
        v.setAttribute("aria-label", tytul);
        ramka.replaceChildren(v);
        reelBox.classList.add("is-video");
        reelBox.showModal();
        // Kliknięcie użytkownika pozwala odtworzyć z dźwiękiem; gdyby przeglądarka odmówiła, startujemy wyciszeni.
        v.play().catch(() => { v.muted = true; v.play().catch(() => {}); });
      } else {
        const f = document.createElement("iframe");
        f.src = `https://www.instagram.com/reel/${encodeURIComponent(a.dataset.reel)}/embed/`;
        f.title = tytul;
        f.allow = "autoplay; encrypted-media; picture-in-picture; fullscreen";
        f.setAttribute("allowfullscreen", "");
        ramka.replaceChildren(f);
        reelBox.showModal();
      }
    }));
}
