/**
 * FizjoAla · formularze na fizjoala.pl → Arkusz Google
 *
 * 1. Zapytanie o trening (strona główna) → zakładka „Zapytania” + e-mail z powiadomieniem.
 * 2. Newsletter                          → zakładka „Newsletter” (wypis przez link ?wypisz=ID).
 * 3. RODO: raz dziennie usuwa zapytania starsze niż 12 miesięcy (funkcja sprzatanie).
 *
 * Instalacja: docs/WDROZENIE.md, krok 1.
 * Po każdej zmianie kodu: Wdróż → Zarządzaj wdrożeniami → Edytuj (ołówek) → Wersja: Nowa wersja → Wdróż.
 *
 * W formularzu NIE zbieramy danych o zdrowiu. Pole „terminy” służy tylko do ustalenia godzin.
 */

// Adres, na który przychodzi powiadomienie o nowym zapytaniu. Zostaw "" żeby wyłączyć.
const EMAIL_POWIADOMIEN = "kontakt@fizjoala.pl";
const NADAWCA = "FizjoAla";
const STRONA = "https://fizjoala.pl";
const MIESIECY_PRZECHOWYWANIA = 12;

const ZAPYTANIA = "Zapytania";
const NAGLOWKI = [
  "Data zgłoszenia", "Imię", "Telefon", "E-mail", "Ścieżka", "Rodzaj treningu", "Preferowane terminy",
  "Status", "Umówiony termin", "Notatki",
];
const STATUSY = ["Do kontaktu", "Nie odebrała", "Umówione", "Klientka", "Nie teraz"];

const NEWSLETTER = "Newsletter";
const NAGLOWKI_NEWS = ["Data zapisu", "E-mail", "Zgoda", "ID", "Wypisana"];

/* =========================== ODBIÓR FORMULARZY =========================== */

function doPost(e) {
  const lock = LockService.getScriptLock();
  try {
    lock.waitLock(10000);
    const d = JSON.parse((e && e.postData && e.postData.contents) || "{}");

    // Pułapka na boty: prawdziwe osoby nie widzą pola „strona”.
    if (d.strona) return json({ ok: true });

    if (d.typ === "newsletter") return json(zapiszNewsletter(d));
    return json(zapiszZapytanie(d));
  } catch (err) {
    return json({ ok: false, error: String(err) });
  } finally {
    lock.releaseLock();
  }
}

function zapiszZapytanie(d) {
  if (!d.imie || !d.telefon) return { ok: false, error: "brak danych" };
  arkusz(ZAPYTANIA, NAGLOWKI, przygotujZapytania).appendRow([
    new Date(),
    bezpieczne(d.imie, 80),
    telefon(d.telefon),
    bezpieczne(d.email, 120),
    bezpieczne(d.sciezka, 40),
    bezpieczne(d.rodzaj, 40),
    bezpieczne(d.terminy, 500),
    "Do kontaktu", "", "",
  ]);
  powiadom(
    "nowe zapytanie: " + bezpieczne(d.imie, 80),
    "Imię: " + d.imie +
    "\nTelefon: " + d.telefon +
    "\nE-mail: " + (d.email || "-") +
    "\nŚcieżka: " + (d.sciezka || "-") +
    "\nRodzaj: " + (d.rodzaj || "-") +
    "\nTerminy: " + (d.terminy || "-"),
    d.email
  );
  return { ok: true };
}

function zapiszNewsletter(d) {
  const email = String(d.email || "").trim().toLowerCase();
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return { ok: false, error: "zły e-mail" };
  const a = arkusz(NEWSLETTER, NAGLOWKI_NEWS);
  const dane = a.getDataRange().getValues();
  for (let i = 1; i < dane.length; i++) {
    if (String(dane[i][1]).toLowerCase() === email) {
      a.getRange(i + 1, 5).setValue(""); // ponowny zapis = znowu aktywna
      return { ok: true };
    }
  }
  a.appendRow([new Date(), bezpieczne(email, 120), "tak (formularz na stronie)", Utilities.getUuid(), ""]);
  return { ok: true };
}

/* ======================= WYPIS Z NEWSLETTERA (link) ======================= */
// Link do wypisu w każdej wiadomości: <adres /exec>?wypisz=<ID z kolumny D>

function doGet(e) {
  const id = e && e.parameter && e.parameter.wypisz;
  let tekst = "Nie znalazłam tego adresu na liście.";
  if (id) {
    const a = arkusz(NEWSLETTER, NAGLOWKI_NEWS);
    const dane = a.getDataRange().getValues();
    for (let i = 1; i < dane.length; i++) {
      if (dane[i][3] === id) {
        a.getRange(i + 1, 5).setValue(new Date());
        tekst = "Wypisano z newslettera FizjoAla. Nie dostaniesz już kolejnych wiadomości.";
        break;
      }
    }
  }
  return HtmlService.createHtmlOutput(
    '<meta name="viewport" content="width=device-width,initial-scale=1">' +
    '<div style="font:18px/1.5 system-ui,sans-serif;max-width:520px;margin:15vh auto;padding:24px;color:#2E211C">' +
    "<p>" + html(tekst) + '</p><p><a href="' + STRONA + '" style="color:#7A4F4A">Wróć na fizjoala.pl</a></p></div>'
  ).setTitle("FizjoAla · newsletter");
}

/* ============================ RODO: SPRZĄTANIE ============================ */

// Usuwa zapytania starsze niż MIESIECY_PRZECHOWYWANIA (wiersze ze statusem „Klientka” zostają).
function sprzatanie() {
  const a = SpreadsheetApp.getActiveSpreadsheet().getSheetByName(ZAPYTANIA);
  if (!a) return;
  const granica = new Date();
  granica.setMonth(granica.getMonth() - MIESIECY_PRZECHOWYWANIA);
  const dane = a.getDataRange().getValues();
  for (let i = dane.length - 1; i >= 1; i--) {
    const data = dane[i][0];
    if (data instanceof Date && data < granica && dane[i][7] !== "Klientka") a.deleteRow(i + 1);
  }
}

// Uruchom RAZ ręcznie (▶ Uruchom), żeby sprzątanie działało codziennie w nocy.
function ustawWyzwalacz() {
  ScriptApp.getProjectTriggers()
    .filter((t) => t.getHandlerFunction() === "sprzatanie")
    .forEach((t) => ScriptApp.deleteTrigger(t));
  ScriptApp.newTrigger("sprzatanie").timeBased().everyDays(1).atHour(3).create();
}

/* ================================ POMOCNICZE ================================ */

function powiadom(temat, tresc, odpowiedzDo) {
  if (!EMAIL_POWIADOMIEN) return;
  const opcje = {
    to: EMAIL_POWIADOMIEN,
    subject: NADAWCA + ": " + temat,
    body: tresc + "\n\nArkusz: " + SpreadsheetApp.getActiveSpreadsheet().getUrl(),
    name: NADAWCA,
  };
  if (odpowiedzDo && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(odpowiedzDo)) opcje.replyTo = odpowiedzDo;
  MailApp.sendEmail(opcje);
}

function arkusz(nazwa, naglowki, przygotuj) {
  const ss = SpreadsheetApp.getActiveSpreadsheet();
  let a = ss.getSheetByName(nazwa);
  if (!a) {
    a = ss.insertSheet(nazwa);
    a.appendRow(naglowki);
    a.setFrozenRows(1);
    a.getRange(1, 1, 1, naglowki.length).setFontWeight("bold");
    if (przygotuj) przygotuj(a);
  }
  return a;
}

function przygotujZapytania(a) {
  const statusy = SpreadsheetApp.newDataValidation().requireValueInList(STATUSY, true).build();
  a.getRange("H2:H").setDataValidation(statusy);
}

function telefon(v) {
  return "'" + String(v).replace(/[^\d +]/g, "").trim().slice(0, 20); // apostrof: numer zostaje tekstem
}

// Przycina tekst i blokuje formuły (=, +, -, @) wpisane do formularza.
function bezpieczne(v, max) {
  let s = String(v == null ? "" : v).trim().slice(0, max);
  if (/^[=+\-@]/.test(s)) s = "'" + s;
  return s;
}

function html(s) {
  return String(s == null ? "" : s).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
}

function json(obj) {
  return ContentService.createTextOutput(JSON.stringify(obj)).setMimeType(ContentService.MimeType.JSON);
}

/* ================================= TESTY ================================= */
// Uruchom ręcznie w edytorze (wybierz funkcję → ▶ Uruchom). Przy pierwszym razie Google poprosi o zgody.

function test() {
  doPost({ postData: { contents: JSON.stringify({
    typ: "zapytanie", imie: "Test", telefon: "600 100 200", email: "",
    sciezka: "po porodzie", rodzaj: "indywidualny", terminy: "test formularza",
  }) } });
}

function testNewsletter() {
  doPost({ postData: { contents: JSON.stringify({ typ: "newsletter", email: "test@example.com" }) } });
}
